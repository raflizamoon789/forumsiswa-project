<?php

namespace App\Providers;

use App\Models\CommentLike;
use App\Models\Like;
use App\Models\Post;
use App\Observers\CommentLikeObserver;
use App\Observers\LikeObserver;
use App\Observers\PostObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Lazy loading melempar exception di local/testing sebagai bukti tidak ada N+1.
        Model::preventLazyLoading(! $this->app->isProduction());

        Post::observe(PostObserver::class);
        Like::observe(LikeObserver::class);
        CommentLike::observe(CommentLikeObserver::class);
    }
}
