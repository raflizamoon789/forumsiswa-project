<?php

namespace App\Support;

use App\Models\Community;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DashboardStats
{
    public static function adminKpis(): array
    {
        return [
            'users'            => User::count(),
            'posts'            => Post::count(),
            'communities'      => Community::count(),
            'pending_reports'  => Report::where('status', 'pending')->count(),
            'posts_taken_down' => self::takedownCount(),
        ];
    }

    public static function postsPerDay(int $days = 30): array
    {
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = DB::table('posts')
            ->selectRaw('DATE(created_at) as d, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->groupBy('d')
            ->pluck('total', 'd');

        $labels = [];
        $data = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $key = $date->format('Y-m-d');
            $labels[] = $date->format('d M');
            $data[] = (int) ($rows[$key] ?? 0);
        }

        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }

    public static function reportsByReason(): array
    {
        $map = [
            'spam'          => 'Spam',
            'hate_speech'   => 'Ujaran kebencian',
            'inappropriate' => 'Tidak pantas',
            'other'         => 'Lainnya',
        ];

        $rows = DB::table('reports')
            ->selectRaw('reason, COUNT(*) as total')
            ->groupBy('reason')
            ->pluck('total', 'reason');

        $labels = [];
        $data = [];

        foreach ($map as $key => $label) {
            $labels[] = $label;
            $data[] = (int) ($rows[$key] ?? 0);
        }

        return [
            'labels' => $labels,
            'data'   => $data,
        ];
    }

    public static function topCommunities(int $n = 5): array
    {
        $communities = Community::withCount('posts')
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->limit($n)
            ->get();

        return [
            'labels' => $communities->pluck('name')->all(),
            'data'   => $communities->pluck('posts_count')->map(fn ($v) => (int) $v)->all(),
        ];
    }

    public static function usersByRole(): array
    {
        $rows = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return [
            'labels' => ['Siswa', 'Moderator', 'Admin'],
            'data'   => [
                (int) ($rows['siswa'] ?? 0),
                (int) ($rows['moderator'] ?? 0),
                (int) ($rows['admin'] ?? 0),
            ],
        ];
    }

    public static function resolutionsPerWeek(int $weeks = 8, ?int $actorId = null): array
    {
        $start = now()->startOfWeek(Carbon::MONDAY)->subWeeks($weeks - 1);

        $query = DB::table('audit_logs')
            ->selectRaw("YEARWEEK(created_at, 1) AS yw, JSON_UNQUOTE(JSON_EXTRACT(payload, '$.action')) AS action, COUNT(*) AS total")
            ->where('event', 'report_resolved')
            ->where('created_at', '>=', $start);

        if ($actorId !== null) {
            $query->where('actor_id', $actorId);
        }

        $rows = $query->groupBy('yw', 'action')->get();

        $counts = [];
        foreach ($rows as $row) {
            if (in_array($row->action, ['dismiss', 'takedown'], true)) {
                $counts[(string) $row->yw][$row->action] = (int) $row->total;
            }
        }

        $labels = [];
        $dismiss = [];
        $takedown = [];

        for ($i = 0; $i < $weeks; $i++) {
            $d = $start->copy()->addWeeks($i);
            $ywKey = $d->isoWeekYear . str_pad((string) $d->isoWeek, 2, '0', STR_PAD_LEFT);
            $labels[] = 'W' . str_pad((string) $d->isoWeek, 2, '0', STR_PAD_LEFT);
            $dismiss[] = $counts[$ywKey]['dismiss'] ?? 0;
            $takedown[] = $counts[$ywKey]['takedown'] ?? 0;
        }

        return [
            'labels'   => $labels,
            'dismiss'  => $dismiss,
            'takedown' => $takedown,
        ];
    }

    public static function moderatorKpis(User $me): array
    {
        return [
            'pending'          => Report::where('status', 'pending')->count(),
            'reviewed'         => Report::where('status', 'reviewed')->count(),
            'handled_today'    => DB::table('audit_logs')
                ->where('event', 'report_resolved')
                ->where('actor_id', $me->id)
                ->whereRaw('DATE(created_at) = CURDATE()')
                ->count(),
            'posts_taken_down' => self::takedownCount(),
        ];
    }

    public static function reportsByStatus(): array
    {
        $rows = DB::table('reports')
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'labels' => [
                'Pending',
                'Reviewed',
                'Resolved (post tetap)',
                'Takedown (post diturunkan)',
            ],
            'data' => [
                (int) ($rows['pending'] ?? 0),
                (int) ($rows['reviewed'] ?? 0),
                (int) ($rows['resolved'] ?? 0),
                self::takedownCount(),
            ],
        ];
    }

    public static function oldestPending(int $n = 5): Collection
    {
        return Report::with([
            'post:id,user_id,community_id,content',
            'post.user:id,name',
            'post.community:id,name',
            'reporter:id,name',
        ])
            ->where('status', 'pending')
            ->oldest()
            ->limit($n)
            ->get();
    }

    private static function takedownCount(): int
    {
        return DB::table('audit_logs')
            ->where('event', 'post_deleted')
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(payload, '$.via')) = ?", ['takedown'])
            ->count();
    }
}
