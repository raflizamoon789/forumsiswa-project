<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Community;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        $users       = User::pluck('id');
        $communities = Community::pluck('id');
        $now         = now();

        // 1. Keanggotaan: tiap user bergabung ke 2-4 komunitas (community_id => [user_id])
        $members = [];
        $pivot   = [];
        foreach ($users as $uid) {
            foreach ($communities->random(rand(2, 4)) as $cid) {
                $pivot[]        = ['user_id' => $uid, 'community_id' => $cid, 'created_at' => $now];
                $members[$cid][] = $uid;
            }
        }
        DB::table('community_user')->insert($pivot);

        // 2. Posts: 6-10 per komunitas, penulis harus anggota komunitas
        $posts = collect();
        foreach ($communities as $cid) {
            $ids = $members[$cid] ?? [];
            if (count($ids) < 2) {
                continue;
            }
            $n = rand(6, 10);
            for ($i = 0; $i < $n; $i++) {
                $posts->push(Post::factory()->create([
                    'user_id'      => Arr::random($ids),
                    'community_id' => $cid,
                ]));
            }
        }

        // 3. Comments: 0-5 per post, oleh anggota komunitas, setelah post dibuat
        foreach ($posts as $post) {
            $ids = $members[$post->community_id];
            $n   = rand(0, 5);
            for ($i = 0; $i < $n; $i++) {
                $at = fake()->dateTimeBetween($post->created_at, 'now');
                Comment::factory()->create([
                    'post_id'    => $post->id,
                    'user_id'    => Arr::random($ids),
                    'created_at' => $at,
                    'updated_at' => $at,
                ]);
            }
        }

        // 4. Likes: anggota lain (bukan penulis), tanpa duplikat
        $likes = [];
        foreach ($posts as $post) {
            $pool = array_values(array_diff($members[$post->community_id], [$post->user_id]));
            shuffle($pool);
            foreach (array_slice($pool, 0, rand(0, min(10, count($pool)))) as $uid) {
                $likes[] = [
                    'post_id'    => $post->id,
                    'user_id'    => $uid,
                    'created_at' => fake()->dateTimeBetween($post->created_at, 'now'),
                ];
            }
        }
        foreach (array_chunk($likes, 500) as $chunk) {
            DB::table('likes')->insert($chunk);
        }

        // 5. Reports: 6 pending, 3 reviewed, 5 resolved, tanpa pasangan (post, pelapor) ganda
        $mods    = User::where('role', 'moderator')->pluck('id');
        $reasons = ['spam', 'hate_speech', 'inappropriate', 'other'];
        $plan    = array_merge(
            array_fill(0, 6, 'pending'),
            array_fill(0, 3, 'reviewed'),
            array_fill(0, 5, 'resolved'),
        );

        $used = [];
        $rows = [];
        foreach ($plan as $status) {
            $post     = $posts->random();
            $pool     = array_values(array_diff($members[$post->community_id], [$post->user_id]));
            if (empty($pool)) {
                continue;
            }
            $reporter = Arr::random($pool);
            $key      = $post->id . '-' . $reporter;
            if (isset($used[$key])) {
                continue;
            }
            $used[$key] = true;

            $at     = fake()->dateTimeBetween($post->created_at, 'now');
            $rows[] = [
                'post_id'     => $post->id,
                'reported_by' => $reporter,
                'handled_by'  => $status === 'pending' ? null : $mods->random(),
                'reason'      => Arr::random($reasons),
                'status'      => $status,
                'created_at'  => $at,
                'updated_at'  => $at,
            ];
        }
        DB::table('reports')->insert($rows);
    }
}
