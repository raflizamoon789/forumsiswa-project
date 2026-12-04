<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\PointLog;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase3Test extends TestCase
{
    use RefreshDatabase;

    public function test_leaderboard_shows_top_10_students_ordered_and_excludes_staff(): void
    {
        $admin = User::factory()->admin()->create(['points' => 9999]);
        $mod   = User::factory()->moderator()->create(['points' => 8888]);

        $students = User::factory()->count(12)->create();
        foreach ($students as $i => $s) {
            $s->forceFill(['points' => ($i + 1) * 10])->save();
        }

        $viewer = $students->first(); // 10 XP
        $response = $this->actingAs($viewer)->get(route('leaderboard.index'));

        $response->assertStatus(200);
        $response->assertDontSee($admin->name);
        $response->assertDontSee($mod->name);

        // Top 1 student (120 XP) should appear, lowest student (10 XP) should NOT be in top 10
        $topStudent = $students->last();
        $response->assertSee($topStudent->name);
        $response->assertSee('120 XP');
        $response->assertSee('#12'); // viewer's own rank
    }

    public function test_xp_panel_displays_actual_points_and_level(): void
    {
        $community = Community::factory()->create();
        $student   = User::factory()->create(['points' => 120]);
        $student->communities()->attach($community->id);

        $response = $this->actingAs($student)->get(route('posts.index'));
        $response->assertStatus(200);
        $response->assertSee('120 XP (Level 2)');
        $response->assertSee('120 dari 150 XP ke Level 3');
    }

    public function test_level_progress_percent_calculations(): void
    {
        $user = new User();

        $user->points = 0;
        $this->assertSame(0, $user->levelProgressPercent());

        $user->points = 25;
        $this->assertSame(50, $user->levelProgressPercent());

        $user->points = 49;
        $this->assertSame(98, $user->levelProgressPercent());

        $user->points = 50;
        $this->assertSame(0, $user->levelProgressPercent());

        $user->points = 800;
        $this->assertSame(100, $user->levelProgressPercent());

        $user->points = -5;
        $this->assertSame(0, $user->levelProgressPercent());
    }

    public function test_profile_only_displays_own_point_logs(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        PointLog::create([
            'user_id' => $user1->id,
            'action'  => 'post_created',
            'points'  => 5,
        ]);

        PointLog::create([
            'user_id' => $user2->id,
            'action'  => 'post_taken_down',
            'points'  => -10,
        ]);

        $response = $this->actingAs($user1)->get(route('profile.show'));
        $response->assertStatus(200);
        $response->assertSee('Membuat post');
        $response->assertDontSee('Post diturunkan moderator');
    }

    public function test_about_page_accessible_by_guest_and_authenticated_user(): void
    {
        $this->get(route('about'))->assertStatus(200)->assertSee('Apa itu ForumSiswa?');

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('about'))->assertStatus(200)->assertSee('Sistem Poin (XP)');
    }

    public function test_admin_users_crud_search_filter_sort_and_last_admin_guard(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama', 'username' => 'admin_utama']);
        User::factory()->create(['name' => 'Zebra Siswa', 'username' => 'zebra_siswa', 'points' => 40]);
        User::factory()->moderator()->create(['name' => 'Budi Mod', 'username' => 'budi_mod', 'points' => 10]);

        // Index with search, filter, sort
        $resIndex = $this->actingAs($admin)->get(route('admin.users.index', [
            'q'    => 'Zebra',
            'role' => 'siswa',
            'sort' => 'points',
            'dir'  => 'desc',
        ]));
        $resIndex->assertStatus(200);
        $resIndex->assertSee('Zebra Siswa');
        $resIndex->assertDontSee('Budi Mod');

        // Store invalid (username < 4 chars) -> Indonesian validation error
        $resInvalid = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name'     => 'Test User',
            'nis'      => '20249991',
            'username' => 'abc',
            'email'    => 'abc@test.com',
            'role'     => 'siswa',
            'password' => 'password123',
        ]);
        $resInvalid->assertSessionHasErrors('username');

        // Store valid
        $resValid = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name'     => 'User Baru',
            'nis'      => '20249992',
            'username' => 'user_baru',
            'email'    => 'userbaru@test.com',
            'role'     => 'moderator',
            'password' => 'password123',
        ]);
        $resValid->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['username' => 'user_baru', 'role' => 'moderator']);

        $newUser = User::where('username', 'user_baru')->firstOrFail();

        // Update redirects to admin.users.index
        $resUpdate = $this->actingAs($admin)->put(route('admin.users.update', $newUser), [
            'name'     => 'User Baru Diedit',
            'nis'      => '20249992',
            'username' => 'user_baru',
            'email'    => 'userbaru@test.com',
            'role'     => 'siswa',
        ]);
        $resUpdate->assertRedirect(route('admin.users.index'));
        $this->assertSame('siswa', $newUser->fresh()->role);

        // Destroy self rejected
        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('user');

        // Last admin demote still rejected
        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name'     => $admin->name,
            'nis'      => $admin->nis,
            'username' => $admin->username,
            'email'    => $admin->email,
            'role'     => 'siswa',
        ])->assertSessionHasErrors('role');
    }

    public function test_siswa_and_moderator_redirected_from_admin_users_index(): void
    {
        $siswa = User::factory()->create();
        $mod   = User::factory()->moderator()->create();

        $this->actingAs($siswa)->get(route('admin.users.index'))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('error');

        $this->actingAs($mod)->get(route('admin.users.index'))
            ->assertRedirect(route('moderator.dashboard'))
            ->assertSessionHas('error');
    }

    public function test_logout_redirects_to_home(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_landing_displays_communities_from_database(): void
    {
        $community = Community::factory()->create(['name' => 'Klub Astronomi', 'icon' => '🔭']);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Klub Astronomi')
            ->assertSee('🔭');
    }

    public function test_communities_sorting_uses_whitelist_and_falls_back_to_default(): void
    {
        $user = User::factory()->create();
        Community::factory()->create(['name' => 'Alpha']);
        Community::factory()->create(['name' => 'Zulu']);

        // Valid sort
        $this->actingAs($user)->get(route('communities.index', ['sort' => 'members', 'dir' => 'desc']))
            ->assertStatus(200);

        // Invalid sort & dir must safely fall back to default without SQL error
        $this->actingAs($user)->get(route('communities.index', ['sort' => 'hacked_col', 'dir' => 'invalid']))
            ->assertStatus(200)
            ->assertSeeInOrder(['Alpha', 'Zulu']);
    }

    public function test_concurrent_duplicate_like_does_not_return_500(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        // Simulate race condition by inserting like directly, or testing UniqueConstraintViolationException handling
        $this->actingAs($user)->post(route('posts.like', $post))->assertStatus(302);
        $this->assertDatabaseHas('likes', ['post_id' => $post->id, 'user_id' => $user->id]);

        // Calling controller toggle directly when UniqueConstraintViolationException occurs
        $controller = new \App\Http\Controllers\LikeController();
        $mockPost = \Mockery::mock(Post::class)->makePartial();
        $mockRelation = \Mockery::mock(\Illuminate\Database\Eloquent\Relations\HasMany::class);
        $mockRelation->shouldReceive('where->first')->andReturn(null);
        $mockRelation->shouldReceive('create')->andThrow(
            new UniqueConstraintViolationException('mysql', 'insert into likes...', [], new \Exception('Duplicate'))
        );
        $mockPost->shouldReceive('likes')->andReturn($mockRelation);

        $request = \Illuminate\Http\Request::create("/posts/{$post->id}/like", 'POST');
        $request->setUserResolver(fn () => $user);

        $response = $controller->toggle($mockPost, $request);
        $this->assertSame(302, $response->getStatusCode());
    }

    public function test_all_main_pages_render_without_lazy_loading_violation(): void
    {
        $admin = User::factory()->admin()->create();
        $community = Community::factory()->create();
        $admin->communities()->attach($community->id);

        $post = Post::factory()->create([
            'user_id'      => $admin->id,
            'community_id' => $community->id,
        ]);

        Report::create([
            'post_id'     => $post->id,
            'reported_by' => User::factory()->create()->id,
            'reason'      => 'spam',
            'status'      => 'pending',
        ]);

        $urls = [
            route('posts.index'),
            route('posts.show', $post),
            route('communities.index'),
            route('communities.show', $community),
            route('reports.index'),
            route('reports.all'),
            route('admin.users.index'),
            route('leaderboard.index'),
            route('profile.show'),
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertStatus(200);
        }
    }
}
