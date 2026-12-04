<?php

namespace Database\Seeders;

use App\Services\KarmaPointService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PointSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('point_logs')->truncate();

        $rows = [];
        $dailyPostCounts = [];

        $posts = DB::table('posts')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'user_id', 'created_at']);

        foreach ($posts as $p) {
            $dayKey = $p->user_id . '|' . Carbon::parse($p->created_at)->toDateString();
            $dailyPostCounts[$dayKey] = ($dailyPostCounts[$dayKey] ?? 0) + 1;

            if ($dailyPostCounts[$dayKey] <= KarmaPointService::DAILY_POST_POINT_LIMIT) {
                $rows[] = [
                    'user_id' => $p->user_id,
                    'action' => 'post_created',
                    'points' => KarmaPointService::POST_CREATE_POINTS,
                    'source_id' => $p->id,
                    'created_at' => $p->created_at,
                ];
            }
        }

        $postLikes = DB::table('likes')
            ->join('posts', 'posts.id', '=', 'likes.post_id')
            ->whereColumn('posts.user_id', '!=', 'likes.user_id')
            ->get(['posts.user_id as author_id', 'likes.post_id', 'likes.created_at']);

        foreach ($postLikes as $l) {
            $rows[] = [
                'user_id' => $l->author_id,
                'action' => 'like_received',
                'points' => KarmaPointService::LIKE_POINTS,
                'source_id' => $l->post_id,
                'created_at' => $l->created_at,
            ];
        }

        $commentLikes = DB::table('comment_likes')
            ->join('comments', 'comments.id', '=', 'comment_likes.comment_id')
            ->whereColumn('comments.user_id', '!=', 'comment_likes.user_id')
            ->get(['comments.user_id as author_id', 'comment_likes.comment_id', 'comment_likes.created_at']);

        foreach ($commentLikes as $cl) {
            $rows[] = [
                'user_id' => $cl->author_id,
                'action' => 'comment_like_received',
                'points' => KarmaPointService::LIKE_POINTS,
                'source_id' => $cl->comment_id,
                'created_at' => $cl->created_at,
            ];
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('point_logs')->insert($chunk);
        }

        DB::statement('
            UPDATE users
            SET points = COALESCE((SELECT SUM(points) FROM point_logs WHERE point_logs.user_id = users.id), 0)
        ');
    }
}
