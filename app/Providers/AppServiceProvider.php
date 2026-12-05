<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\View;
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
        Relation::enforceMorphMap([
            'post' => ForumPost::class,
            'comment' => ForumComment::class,
        ]);

        View::composer('layouts.public', function ($view) {
            $view->with('announcements', Announcement::query()
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(10)
                ->get());
        });
    }
}
