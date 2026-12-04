<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\KarmaPointService;

class PostObserver
{
    public function __construct(private KarmaPointService $karma) {}

    public function created(Post $post): void
    {
        $this->karma->awardForPostCreated($post);
    }
}
