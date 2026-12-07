<?php

namespace App\Providers;

use App\Models\Announcement;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\MemberNotice;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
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
        // Shared hosting (Hostinger/LiteSpeed) serves over HTTPS but the
        // reverse proxy hides the scheme from PHP. Force secure URLs so
        // generated links, assets and cookies are always https in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Relation::enforceMorphMap([
            'post' => ForumPost::class,
            'comment' => ForumComment::class,
        ]);

        // Anti-spam limits. The system reads each limit at request time.
        // Tests can override a limit through the config.
        RateLimiter::for('join-form', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.join_form', 5))->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('forum-writes', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.forum_writes', 20))->by($request->user()?->id ?: $request->ip()));

        RateLimiter::for('forum-votes', fn (Request $request) => Limit::perMinute((int) config('royalrecruite.rate_limits.forum_votes', 60))->by($request->user()?->id ?: $request->ip()));

        View::composer('layouts.public', function ($view) {
            // Kabar Komunitas is member-only. Guests get no drawer and no
            // personal notices.
            $user = auth()->user();

            $notices = collect();
            if ($user) {
                $notices = MemberNotice::query()
                    ->where('user_id', $user->id)
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(10)
                    ->get();
            }

            $view->with('notices', $notices);
            $view->with('announcements', Announcement::query()
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(10)
                ->get());
        });
    }
}
