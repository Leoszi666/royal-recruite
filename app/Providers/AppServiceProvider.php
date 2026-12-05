<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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

        // Anti spam — batas dibaca saat request agar bisa dioverride di test via config.
        RateLimiter::for('join-form', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.join_form', 5))->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('forum-writes', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.forum_writes', 20))->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('forum-votes', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.forum_votes', 60))->by($request->user()?->id ?: $request->ip()));

        View::composer('layouts.public', function ($view) {
            $view->with('announcements', Announcement::query()
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(10)
                ->get());

            $user = auth()->user();
            $member = $user?->member()->with('chapter')->first();

            $view->with('member', $member);
        });
    }
}
