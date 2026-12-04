<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Community;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase1Test extends TestCase
{
    use RefreshDatabase;

    public function test_login_successful_with_nis_username_and_email(): void
    {
        $user = User::factory()->create([
            'name'     => 'Budi Siswa',
            'nis'      => '2024001',
            'username' => 'siswa',
            'email'    => 'siswa@forumsiswa.test',
            'password' => Hash::make('password'),
        ]);

        // Login with NIS
        $resNis = $this->post('/login', ['login' => '2024001', 'password' => 'password']);
        $resNis->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout');

        // Login with Username
        $resUser = $this->post('/login', ['login' => 'siswa', 'password' => 'password']);
        $resUser->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);
        $this->post('/logout');

        // Login with Email
        $resEmail = $this->post('/login', ['login' => 'siswa@forumsiswa.test', 'password' => 'password']);
        $resEmail->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rate_limiting_after_5_failed_attempts(): void
    {
        User::factory()->create([
            'username' => 'targetuser',
            'password' => Hash::make('correctpassword'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $response = $this->post('/login', ['login' => 'targetuser', 'password' => 'wrongpassword']);
            $response->assertSessionHasErrors('login');
        }

        // 6th attempt must trigger rate limiter
        $blocked = $this->post('/login', ['login' => 'targetuser', 'password' => 'wrongpassword']);
        $blocked->assertSessionHasErrors('login');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('login'));
    }

    public function test_password_change_flow(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('oldpassword123'),
        ]);

        // 1. Wrong current password
        $resWrongOld = $this->actingAs($user)->put('/password/update', [
            'current_password'      => 'wrongpassword',
            'password'              => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $resWrongOld->assertSessionHasErrors('current_password');

        // 2. New password too short (< 8 chars)
        $resShort = $this->actingAs($user)->put('/password/update', [
            'current_password'      => 'oldpassword123',
            'password'              => 'short1',
            'password_confirmation' => 'short1',
        ]);
        $resShort->assertSessionHasErrors('password');

        // 3. Successful change
        $resSuccess = $this->actingAs($user)->put('/password/update', [
            'current_password'      => 'oldpassword123',
            'password'              => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $resSuccess->assertRedirect(route('password.edit'));
        $resSuccess->assertSessionHas('status', 'Password berhasil diubah.');

        // Re-login with new password
        $this->post('/logout');
        $reLogin = $this->post('/login', [
            'login'    => $user->username,
            'password' => 'newpassword123',
        ]);
        $reLogin->assertRedirect(route('posts.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_post_policy_create_delete_and_report(): void
    {
        $student1 = User::factory()->create();
        $student2 = User::factory()->create();
        $mod      = User::factory()->moderator()->create();

        $community = Community::factory()->create();

        // 1. PostPolicy create: unjoined student cannot create post
        $resUnjoined = $this->actingAs($student1)->post("/communities/{$community->id}/posts", [
            'content' => 'Belum gabung nih',
        ]);
        $resUnjoined->assertStatus(403);

        // Joined student can create post
        $student1->communities()->attach($community->id);
        $resJoined = $this->actingAs($student1)->post("/communities/{$community->id}/posts", [
            'content' => 'Halo semua sudah gabung',
        ]);
        $resJoined->assertStatus(302);
        $post = Post::first();

        // 2. PostPolicy delete: student2 cannot delete student1's post
        $this->actingAs($student2)->delete("/posts/{$post->id}")->assertStatus(403);

        // Moderator CAN delete student1's post
        $this->actingAs($mod)->delete("/posts/{$post->id}")->assertStatus(302);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);

        // Recreate post
        $post = Post::create([
            'user_id'      => $student1->id,
            'community_id' => $community->id,
            'content'      => 'Post for report test',
        ]);

        // 3. PostPolicy report: cannot report own post
        $this->actingAs($student1)->post("/posts/{$post->id}/report", ['reason' => 'spam'])->assertStatus(403);

        // Student2 can report post
        $this->actingAs($student2)->post("/posts/{$post->id}/report", ['reason' => 'spam'])->assertStatus(302);
        $this->assertDatabaseHas('reports', [
            'post_id'     => $post->id,
            'reported_by' => $student2->id,
            'status'      => 'pending',
        ]);

        // Student2 cannot report again while still pending
        $this->actingAs($student2)->post("/posts/{$post->id}/report", ['reason' => 'spam'])->assertStatus(403);
    }

    public function test_comment_policy_delete(): void
    {
        $author = User::factory()->create();
        $other  = User::factory()->create();
        $mod    = User::factory()->moderator()->create();

        $community = Community::factory()->create();
        $post      = Post::factory()->create(['community_id' => $community->id]);
        $comment   = Comment::factory()->create(['post_id' => $post->id, 'user_id' => $author->id]);

        // Other student cannot delete comment
        $this->actingAs($other)->delete("/posts/{$post->id}/comments/{$comment->id}")->assertStatus(403);

        // Moderator can delete comment
        $this->actingAs($mod)->delete("/posts/{$post->id}/comments/{$comment->id}")->assertStatus(302);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_user_level_thresholds_calculation(): void
    {
        $user = User::factory()->create(['points' => 0]);
        $this->assertEquals(1, $user->level);

        $user->points = 49;
        $this->assertEquals(1, $user->level);

        $user->points = 50;
        $this->assertEquals(2, $user->level);

        $user->points = 150;
        $this->assertEquals(3, $user->level);

        $user->points = 300;
        $this->assertEquals(4, $user->level);

        $user->points = 500;
        $this->assertEquals(5, $user->level);

        $user->points = 800;
        $this->assertEquals(6, $user->level);

        $user->points = 1500;
        $this->assertEquals(6, $user->level);
    }
}
