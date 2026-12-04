<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\Like;
use App\Models\PointLog;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class KarmaPointService
{
    public const POST_CREATE_POINTS = 1;
    public const DAILY_POST_POINT_LIMIT = 3;
    public const LIKE_POINTS = 2;

    public function awardForPostCreated(Post $post): void
    {
        DB::transaction(function () use ($post) {
            User::whereKey($post->user_id)->lockForUpdate()->first();

            $createdAt = $post->created_at ?? now();
            $awardedToday = PointLog::where('user_id', $post->user_id)
                ->where('action', 'post_created')
                ->whereDate('created_at', $createdAt->toDateString())
                ->count();

            if ($awardedToday >= self::DAILY_POST_POINT_LIMIT) {
                return;
            }

            PointLog::create([
                'user_id' => $post->user_id,
                'action' => 'post_created',
                'points' => self::POST_CREATE_POINTS,
                'source_id' => $post->id,
                'created_at' => $createdAt,
            ]);

            User::whereKey($post->user_id)->increment('points', self::POST_CREATE_POINTS);
        });
    }

    public function awardForPostLike(Like $like): void
    {
        $post = $like->post()->select('id', 'user_id')->first();
        if (! $post || $post->user_id === $like->user_id) {
            return;
        }

        DB::transaction(function () use ($post, $like) {
            PointLog::create([
                'user_id' => $post->user_id,
                'action' => 'like_received',
                'points' => self::LIKE_POINTS,
                'source_id' => $post->id,
                'created_at' => $like->created_at ?? now(),
            ]);

            User::whereKey($post->user_id)->increment('points', self::LIKE_POINTS);
        });
    }

    public function revokeForPostLike(Like $like): void
    {
        $post = $like->post()->select('id', 'user_id')->first();
        if (! $post || $post->user_id === $like->user_id) {
            return;
        }

        DB::transaction(function () use ($post) {
            PointLog::create([
                'user_id' => $post->user_id,
                'action' => 'like_revoked',
                'points' => -self::LIKE_POINTS,
                'source_id' => $post->id,
                'created_at' => now(),
            ]);

            User::whereKey($post->user_id)->decrement('points', self::LIKE_POINTS);
        });
    }

    public function awardForCommentLike(CommentLike $commentLike): void
    {
        $comment = $commentLike->comment()->select('id', 'user_id')->first();
        if (! $comment || $comment->user_id === $commentLike->user_id) {
            return;
        }

        DB::transaction(function () use ($comment, $commentLike) {
            PointLog::create([
                'user_id' => $comment->user_id,
                'action' => 'comment_like_received',
                'points' => self::LIKE_POINTS,
                'source_id' => $comment->id,
                'created_at' => $commentLike->created_at ?? now(),
            ]);

            User::whereKey($comment->user_id)->increment('points', self::LIKE_POINTS);
        });
    }

    public function revokeForCommentLike(CommentLike $commentLike): void
    {
        $comment = $commentLike->comment()->select('id', 'user_id')->first();
        if (! $comment || $comment->user_id === $commentLike->user_id) {
            return;
        }

        DB::transaction(function () use ($comment) {
            PointLog::create([
                'user_id' => $comment->user_id,
                'action' => 'comment_like_revoked',
                'points' => -self::LIKE_POINTS,
                'source_id' => $comment->id,
                'created_at' => now(),
            ]);

            User::whereKey($comment->user_id)->decrement('points', self::LIKE_POINTS);
        });
    }

    public function penalizePostTakedown(Post $post): void
    {
        $validLikes = $post->likes()->where('user_id', '!=', $post->user_id)->count();
        $likeClawback = $validLikes * self::LIKE_POINTS;
        $now = now();

        if ($likeClawback > 0) {
            PointLog::create([
                'user_id' => $post->user_id,
                'action' => 'post_likes_clawback',
                'points' => -$likeClawback,
                'source_id' => $post->id,
                'created_at' => $now,
            ]);
        }

        PointLog::create([
            'user_id' => $post->user_id,
            'action' => 'post_taken_down',
            'points' => PointLog::TAKEDOWN_PENALTY,
            'source_id' => $post->id,
            'created_at' => $now,
        ]);

        User::whereKey($post->user_id)->decrement(
            'points',
            $likeClawback + abs(PointLog::TAKEDOWN_PENALTY)
        );
    }

    public function penalizeCommentTakedown(Comment $comment): void
    {
        $validLikes = $comment->likes()->where('user_id', '!=', $comment->user_id)->count();
        $likeClawback = $validLikes * self::LIKE_POINTS;
        $now = now();

        if ($likeClawback > 0) {
            PointLog::create([
                'user_id' => $comment->user_id,
                'action' => 'comment_likes_clawback',
                'points' => -$likeClawback,
                'source_id' => $comment->id,
                'created_at' => $now,
            ]);
        }

        PointLog::create([
            'user_id' => $comment->user_id,
            'action' => 'comment_taken_down',
            'points' => PointLog::TAKEDOWN_PENALTY,
            'source_id' => $comment->id,
            'created_at' => $now,
        ]);

        User::whereKey($comment->user_id)->decrement(
            'points',
            $likeClawback + abs(PointLog::TAKEDOWN_PENALTY)
        );
    }
}
