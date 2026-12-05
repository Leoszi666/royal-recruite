<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Event;
use App\Models\ForumPost;
use App\Models\HeroSlide;
use App\Models\Member;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->whenEmpty(fn () => $this->fallbackHeroSlides());

        $chapters = Chapter::query()
            ->where('is_active', true)
            ->with(['members' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();

        $events = Event::query()
            ->with('chapter')
            ->where('is_published', true)
            ->upcoming()
            ->orderBy('event_date')
            ->limit(6)
            ->get();

        if ($events->isEmpty()) {
            $events = Event::query()
                ->with('chapter')
                ->where('is_published', true)
                ->orderByDesc('event_date')
                ->limit(6)
                ->get();
        }

        $stats = [
            'chapters' => $chapters->count().' Kota',
            'riders' => Member::count(),
            'next_ride' => $events->first()?->event_date?->locale('id')->translatedFormat('d M') ?? '—',
        ];

        $member = $request->user()?->member()->with('chapter')->first();
        $card = $member?->cards()->orderByDesc('id')->first();

        $forumPosts = ForumPost::query()
            ->with(['user', 'chapter'])
            ->withCount('allComments')
            ->orderByDesc('upvotes')
            ->get()
            ->map(fn (ForumPost $post) => [
                'id' => $post->id,
                'category' => $post->category,
                'categoryLabel' => ForumPost::CATEGORY_LABELS[$post->category] ?? $post->category,
                'author' => $post->user?->name ?? 'Anonim',
                'chapter' => $post->chapter?->name ?? '-',
                'time' => $post->created_at->locale('id')->diffForHumans(),
                'upvotes' => (int) $post->upvotes,
                'comments' => (int) $post->all_comments_count,
                'solved' => (bool) $post->is_solved,
                'title' => $post->title,
                'body' => $post->body,
            ]);

        return view('landing', [
            'heroSlides' => $heroSlides,
            'chapters' => $chapters,
            'events' => $events,
            'stats' => $stats,
            'nextEvent' => $events->first(),
            'member' => $member,
            'card' => $card,
            'bikeModels' => config('royalrecruite.bike_models'),
            'forumPosts' => $forumPosts,
        ]);
    }

    /**
     * Cadangan hero bila tabel hero_slides kosong (mis. setelah refresh seeder parsial).
     */
    private function fallbackHeroSlides()
    {
        return collect([
            new HeroSlide([
                'image_path' => 'assets/moto-himalayan-batch1-and-2.jpg',
                'title' => 'PURE RIDING NUSANTARA',
                'description' => 'Wadah kebersamaan pengendara Royal Enfield lintas kota di Indonesia. Berbagi rute touring, merawat persaudaraan, dan berkendara tanpa sekat dari barat hingga timur Nusantara.',
            ]),
            new HeroSlide([
                'image_path' => 'assets/hero_sliding_banner_enhanced_16_9.jpeg',
                'title' => 'RIDE THE LONG WAY',
                'description' => 'Rute touring panjang lintas pulau — komunitas siap mengawal, dari Sabang sampai Papua.',
            ]),
            new HeroSlide([
                'image_path' => 'assets/adventure-thumbnail.jpg',
                'title' => 'BROTHERHOOD ON TWO WHEELS',
                'description' => 'Persaudaraan di atas dua roda — kopdar, sunmori, dan touring bersama se-Indonesia.',
            ]),
        ]);
    }
}
