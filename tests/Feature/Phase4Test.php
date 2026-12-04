<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use App\Support\DashboardStats;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Phase4Test extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_access_control_per_role(): void
    {
        $siswa = User::factory()->create();
        $mod   = User::factory()->moderator()->create();
        $admin = User::factory()->admin()->create();

        // Guest redirected to login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard.charts'))->assertRedirect(route('login'));
        $this->get(route('moderator.dashboard'))->assertRedirect(route('login'));
        $this->get(route('moderator.dashboard.charts'))->assertRedirect(route('login'));

        // Siswa redirected to posts.index with error
        foreach (['admin.dashboard', 'admin.dashboard.charts', 'moderator.dashboard', 'moderator.dashboard.charts'] as $r) {
            $this->actingAs($siswa)->get(route($r))
                ->assertRedirect(route('posts.index'))
                ->assertSessionHas('error');
        }

        // Moderator can access moderator.*, redirected to moderator.dashboard from admin.*
        $this->actingAs($mod)->get(route('moderator.dashboard'))->assertStatus(200);
        $this->actingAs($mod)->get(route('moderator.dashboard.charts'))->assertStatus(200);
        $this->actingAs($mod)->get(route('admin.dashboard'))->assertRedirect(route('moderator.dashboard'))->assertSessionHas('error');
        $this->actingAs($mod)->get(route('admin.dashboard.charts'))->assertRedirect(route('moderator.dashboard'))->assertSessionHas('error');

        // Admin can access all 4
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.dashboard.charts'))->assertStatus(200);
        $this->actingAs($admin)->get(route('moderator.dashboard'))->assertStatus(200);
        $this->actingAs($admin)->get(route('moderator.dashboard.charts'))->assertStatus(200);
    }

    public function test_home_route_and_login_redirect_per_role(): void
    {
        $siswa = User::factory()->create(['password' => Hash::make('password123')]);
        $mod   = User::factory()->moderator()->create(['password' => Hash::make('password123')]);
        $admin = User::factory()->admin()->create(['password' => Hash::make('password123')]);

        $this->assertSame('posts.index', $siswa->homeRoute());
        $this->assertSame('moderator.dashboard', $mod->homeRoute());
        $this->assertSame('admin.dashboard', $admin->homeRoute());

        $this->post('/login', ['login' => $admin->username, 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => $mod->username, 'password' => 'password123'])
            ->assertRedirect(route('moderator.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['login' => $siswa->username, 'password' => 'password123'])
            ->assertRedirect(route('posts.index'));
    }

    public function test_admin_charts_json_contract_and_posts_per_day_30_points(): void
    {
        $admin = User::factory()->admin()->create();
        $community = Community::factory()->create();

        Post::factory()->count(3)->create([
            'user_id'      => $admin->id,
            'community_id' => $community->id,
            'created_at'   => now()->subDays(2),
        ]);
        Post::factory()->count(2)->create([
            'user_id'      => $admin->id,
            'community_id' => $community->id,
            'created_at'   => now(),
        ]);

        $res = $this->actingAs($admin)->getJson(route('admin.dashboard.charts'));
        $res->assertStatus(200)->assertJsonStructure([
            'posts_per_day'        => ['labels', 'data'],
            'reports_by_reason'    => ['labels', 'data'],
            'top_communities'      => ['labels', 'data'],
            'users_by_role'        => ['labels', 'data'],
            'resolutions_per_week' => ['labels', 'dismiss', 'takedown'],
        ]);

        $json = $res->json();
        $this->assertCount(30, $json['posts_per_day']['labels']);
        $this->assertCount(30, $json['posts_per_day']['data']);
        $this->assertSame(5, array_sum($json['posts_per_day']['data']));
        $this->assertContains(0, $json['posts_per_day']['data']);
    }

    public function test_reports_by_reason_always_has_four_keys_matching_reports_table(): void
    {
        $admin = User::factory()->admin()->create();
        $post  = Post::factory()->create();

        Report::create(['post_id' => $post->id, 'reported_by' => User::factory()->create()->id, 'reason' => 'spam', 'status' => 'pending']);
        Report::create(['post_id' => $post->id, 'reported_by' => User::factory()->create()->id, 'reason' => 'spam', 'status' => 'pending']);
        Report::create(['post_id' => $post->id, 'reported_by' => User::factory()->create()->id, 'reason' => 'other', 'status' => 'reviewed', 'handled_by' => $admin->id]);

        $res = $this->actingAs($admin)->getJson(route('admin.dashboard.charts'))->assertStatus(200);
        $rbr = $res->json('reports_by_reason');

        $this->assertSame(['Spam', 'Ujaran kebencian', 'Tidak pantas', 'Lainnya'], $rbr['labels']);
        $this->assertSame([2, 0, 0, 1], $rbr['data']);
    }

    public function test_real_takedown_and_dismiss_update_audit_stats(): void
    {
        $mod = User::factory()->moderator()->create();
        $post1 = Post::factory()->create();
        $post2 = Post::factory()->create();

        $r1 = Report::create(['post_id' => $post1->id, 'reported_by' => User::factory()->create()->id, 'reason' => 'spam', 'status' => 'pending']);
        $r2 = Report::create(['post_id' => $post2->id, 'reported_by' => User::factory()->create()->id, 'reason' => 'hate_speech', 'status' => 'pending']);

        // Takedown r1
        $this->actingAs($mod)->post(route('reports.resolve', $r1), ['action' => 'takedown'])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('reports', ['id' => $r1->id]); // cascade deleted

        // Dismiss r2
        $this->actingAs($mod)->post(route('reports.resolve', $r2), ['action' => 'dismiss'])->assertSessionHasNoErrors();

        $kpis = DashboardStats::moderatorKpis($mod);
        $this->assertSame(1, $kpis['posts_taken_down']);
        $this->assertSame(2, $kpis['handled_today']);

        $modCharts = $this->actingAs($mod)->getJson(route('moderator.dashboard.charts'))->assertStatus(200)->json();
        $this->assertSame(1, array_sum($modCharts['resolutions_per_week']['takedown']));
        $this->assertSame(1, array_sum($modCharts['resolutions_per_week']['dismiss']));
    }

    public function test_resolutions_per_week_year_boundary_matches_mysql_yearweek(): void
    {
        $mod = User::factory()->moderator()->create();

        // 2026-12-31 (Thursday, ISO week 53 of 2026) and 2027-01-01 (Friday, ISO week 53 of 2026)
        Carbon::setTestNow(Carbon::create(2027, 1, 2, 12, 0, 0));

        DB::table('audit_logs')->insert([
            [
                'event'      => 'report_resolved',
                'entity_id'  => 1,
                'actor_id'   => $mod->id,
                'payload'    => json_encode(['post_id' => 1, 'reason' => 'spam', 'action' => 'takedown']),
                'created_at' => '2026-12-31 10:00:00',
            ],
            [
                'event'      => 'report_resolved',
                'entity_id'  => 2,
                'actor_id'   => $mod->id,
                'payload'    => json_encode(['post_id' => 2, 'reason' => 'spam', 'action' => 'dismiss']),
                'created_at' => '2027-01-01 10:00:00',
            ],
        ]);

        $res = DashboardStats::resolutionsPerWeek(8);
        Carbon::setTestNow();

        $this->assertSame('W53', end($res['labels']));
        $this->assertSame(1, end($res['takedown']));
        $this->assertSame(1, end($res['dismiss']));
    }

    public function test_oldest_pending_max_5_and_dashboards_have_no_lazy_loading(): void
    {
        $admin = User::factory()->admin()->create();
        $mod   = User::factory()->moderator()->create();
        $post  = Post::factory()->create();

        for ($i = 0; $i < 7; $i++) {
            Report::create([
                'post_id'     => $post->id,
                'reported_by' => User::factory()->create()->id,
                'reason'      => 'spam',
                'status'      => 'pending',
                'created_at'  => now()->subMinutes(10 - $i),
            ]);
        }

        $oldest = DashboardStats::oldestPending(5);
        $this->assertCount(5, $oldest);
        $this->assertTrue($oldest->first()->created_at->lte($oldest->last()->created_at));

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
        $this->actingAs($mod)->get(route('moderator.dashboard'))->assertStatus(200);
    }

    public function test_pdf_export_valid_empty_range_invalid_filter_and_no_n_plus_1(): void
    {
        $mod = User::factory()->moderator()->create();
        $siswa = User::factory()->create();

        // Siswa cannot export
        $this->actingAs($siswa)->get(route('reports.export.pdf'))
            ->assertRedirect(route('posts.index'))
            ->assertSessionHas('error');

        // Empty range -> back with error
        $this->actingAs($mod)->get(route('reports.export.pdf'))
            ->assertStatus(302)
            ->assertSessionHas('error', 'Tidak ada data pada rentang ini.');

        // Invalid filter rejected
        $this->actingAs($mod)->get(route('reports.export.pdf', ['status' => 'foo']))
            ->assertSessionHasErrors('status');
        $this->actingAs($mod)->get(route('reports.export.pdf', ['from' => '2026-12-10', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');

        // Seed 50 reports and verify query count does not scale per row
        $post = Post::factory()->create();
        for ($i = 0; $i < 50; $i++) {
            Report::create([
                'post_id'     => $post->id,
                'reported_by' => User::factory()->create()->id,
                'reason'      => 'spam',
                'status'      => 'pending',
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();
        $res = $this->actingAs($mod)->get(route('reports.export.pdf'));
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $res->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $res->headers->get('Content-Type'));
        $this->assertNotEmpty($res->getContent());
        $this->assertLessThan(20, count($queries), 'Query export terindikasi N+1');
    }
}
