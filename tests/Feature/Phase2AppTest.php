<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\PointLog;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2AppTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_with_communities_transaction(): void
    {
        $c1 = Community::factory()->create();
        $c2 = Community::factory()->create();

        $response = $this->post('/register', [
            'name'                  => 'Rizki Siswa',
            'nis'                   => '2024999901',
            'username'              => 'rizki_siswa',
            'email'                 => 'rizki@forumsiswa.test',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'communities'           => [$c1->id, $c2->id],
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
        $this->assertGuest();

        $user = User::where('username', 'rizki_siswa')->first();
        $this->assertNotNull($user);
        $this->assertEquals(2, $user->communities()->count());
    }

    public function test_takedown_post_penalizes_author_and_deletes_post(): void
    {
        $community = Community::factory()->create();
        $author = User::factory()->create(['points' => 20]);
        $mod = User::factory()->moderator()->create();

        $post = Post::factory()->create([
            'user_id'      => $author->id,
            'community_id' => $community->id,
        ]);

        $report = Report::create([
            'post_id'     => $post->id,
            'reported_by' => User::factory()->create()->id,
            'reason'      => 'spam',
            'status'      => 'pending',
        ]);

        $pointsBefore = $author->fresh()->points;

        $response = $this->actingAs($mod)->post("/reports/{$report->id}/resolve", [
            'action' => 'takedown',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertEquals($pointsBefore - 10, $author->fresh()->points);
        $this->assertDatabaseHas('point_logs', [
            'user_id' => $author->id,
            'action'  => 'post_taken_down',
            'points'  => -10,
        ]);
    }

    public function test_admin_cannot_demote_or_delete_last_admin(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'admin_satu']);

        // 1. Demote last admin
        $resDemote = $this->actingAs($admin)->put("/admin/users/{$admin->id}", [
            'name'     => $admin->name,
            'nis'      => $admin->nis,
            'username' => $admin->username,
            'email'    => $admin->email,
            'role'     => 'siswa',
        ]);
        $resDemote->assertSessionHasErrors('role');

        // 2. Delete own account
        $resSelfDelete = $this->actingAs($admin)->delete("/admin/users/{$admin->id}");
        $resSelfDelete->assertSessionHasErrors('user');

        // 3. Create another admin then demoting first admin should succeed
        $admin2 = User::factory()->admin()->create(['username' => 'admin_dua']);
        $resDemote2 = $this->actingAs($admin)->put("/admin/users/{$admin2->id}", [
            'name'     => $admin2->name,
            'nis'      => $admin2->nis,
            'username' => $admin2->username,
            'email'    => $admin2->email,
            'role'     => 'moderator',
        ]);
        $resDemote2->assertSessionHasNoErrors();
        $this->assertEquals('moderator', $admin2->fresh()->role);
    }

    public function test_eager_loading_and_no_lazy_loading_violation(): void
    {
        $community = Community::factory()->create();
        $user = User::factory()->create();
        $user->communities()->attach($community->id);

        Post::factory()->count(3)->create([
            'community_id' => $community->id,
            'user_id'      => $user->id,
        ]);

        // Dashboard posts
        $resPosts = $this->actingAs($user)->get('/posts');
        $resPosts->assertStatus(200);

        // Community index
        $resCommunities = $this->actingAs($user)->get('/communities');
        $resCommunities->assertStatus(200);

        // Community show
        $resCommShow = $this->actingAs($user)->get("/communities/{$community->id}");
        $resCommShow->assertStatus(200);
    }
}
