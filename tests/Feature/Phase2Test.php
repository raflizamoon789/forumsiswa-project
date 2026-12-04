<?php

namespace Tests\Feature;

use App\Models\Community;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class Phase2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $this->markTestSkipped('Trigger hanya diuji di MySQL/MariaDB.');
        }
    }

    /** Penulis (1 poin dari post) + N like (2*N poin) + 1 laporan pending. */
    private function scenario(int $likes = 3): array
    {
        $community = Community::factory()->create();
        $author    = User::factory()->create();
        $post      = Post::factory()->create(['user_id' => $author->id, 'community_id' => $community->id]);

        foreach (User::factory()->count($likes)->create() as $liker) {
            Like::create(['post_id' => $post->id, 'user_id' => $liker->id]);
        }

        $reportId = DB::table('reports')->insertGetId([
            'post_id' => $post->id, 'reported_by' => User::factory()->create()->id,
            'handled_by' => null, 'reason' => 'spam', 'status' => 'pending',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return [$author, $post, $reportId];
    }

    public function test_observer_karma_memberi_poin_post_dan_like(): void
    {
        [$author] = $this->scenario(3);
        $this->assertSame(7, $author->fresh()->points); // 1 + (3 * 2)
    }

    public function test_unlike_membalik_dua_poin_karma(): void
    {
        [$author, $post] = $this->scenario(2);
        $like = Like::where('post_id', $post->id)->firstOrFail();

        $like->delete();

        $this->assertSame(3, $author->fresh()->points); // 1 + 4 - 2
        $this->assertDatabaseHas('point_logs', ['user_id' => $author->id, 'action' => 'like_revoked', 'points' => -2]);
    }

    public function test_takedown_tidak_memotong_poin_ganda_dan_tercatat_audit(): void
    {
        [$author, $post, $reportId] = $this->scenario(3);
        $mod = User::factory()->moderator()->create();

        $this->actingAs($mod)->post("/reports/{$reportId}/resolve", ['action' => 'takedown'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        $this->assertSame(-9, $author->fresh()->points); // 7 - 6 (clawback) - 10 (penalti)
        $this->assertDatabaseHas('point_logs', ['user_id' => $author->id, 'action' => 'post_likes_clawback', 'points' => -6]);
        $this->assertDatabaseHas('point_logs', ['user_id' => $author->id, 'action' => 'post_taken_down', 'points' => -10]);
        $this->assertSame(-9, (int) DB::table('point_logs')->where('user_id', $author->id)->sum('points')); // invarian ledger
        $this->assertDatabaseHas('audit_logs', ['event' => 'report_resolved', 'entity_id' => $reportId, 'actor_id' => $mod->id]);
        $this->assertDatabaseHas('audit_logs', ['event' => 'post_deleted', 'entity_id' => $post->id, 'actor_id' => $mod->id]);
    }

    public function test_dismiss_menjaga_post_dan_resolve_kedua_ditolak(): void
    {
        [$author, $post, $reportId] = $this->scenario(1);
        $mod = User::factory()->moderator()->create();

        $this->actingAs($mod)->post("/reports/{$reportId}/resolve", ['action' => 'dismiss'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
        $this->assertSame(3, $author->fresh()->points); // 1 + 2

        $this->actingAs($mod)->post("/reports/{$reportId}/resolve", ['action' => 'dismiss'])->assertSessionHasErrors('report');
    }

    public function test_guard_trigger_menolak_status_mundur(): void
    {
        [, , $reportId] = $this->scenario(0);
        $mod = User::factory()->moderator()->create();
        DB::table('reports')->where('id', $reportId)->update(['status' => 'resolved', 'handled_by' => $mod->id]);

        $this->expectException(QueryException::class);
        DB::table('reports')->where('id', $reportId)->update(['status' => 'pending']);
    }

    public function test_admin_terakhir_tidak_bisa_diturunkan_dan_perubahan_role_diaudit(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = fn (User $u, string $role) => [
            'name' => $u->name, 'nis' => $u->nis, 'username' => $u->username, 'email' => $u->email, 'role' => $role,
        ];

        $this->actingAs($admin)->put("/admin/users/{$admin->id}", $payload($admin, 'siswa'))
            ->assertSessionHasErrors('role');

        $siswa = User::factory()->create();
        $this->actingAs($admin)->put("/admin/users/{$siswa->id}", $payload($siswa, 'moderator'))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('audit_logs', ['event' => 'role_changed', 'entity_id' => $siswa->id, 'actor_id' => $admin->id]);
    }
}
