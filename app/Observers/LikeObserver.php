<?php

namespace App\Observers;

use App\Models\Like;
use App\Services\KarmaPointService;

class LikeObserver
{
    public function __construct(private KarmaPointService $karma) {}

    public function created(Like $like): void
    {
        $this->karma->awardForPostLike($like);
    }

    public function deleted(Like $like): void
    {
        $this->karma->revokeForPostLike($like);
    }
}
