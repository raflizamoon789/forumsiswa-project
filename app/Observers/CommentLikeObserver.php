<?php

namespace App\Observers;

use App\Models\CommentLike;
use App\Services\KarmaPointService;

class CommentLikeObserver
{
    public function __construct(private KarmaPointService $karma) {}

    public function created(CommentLike $commentLike): void
    {
        $this->karma->awardForCommentLike($commentLike);
    }

    public function deleted(CommentLike $commentLike): void
    {
        $this->karma->revokeForCommentLike($commentLike);
    }
}
