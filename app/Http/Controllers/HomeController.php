<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Event;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\HeroSlide;
use App\Models\Member;
use App\Models\User;
use App\Models\Vote;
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

        // Semua ride terpublikasi ikut tampil di slider: agenda mendatang
        // di depan (urut tanggal), ride yang sudah lewat menyusul di belakang
        // (terbaru dulu) agar tidak ada data yang hilang dari view.
        $today = now()->toDateString();

        $allEvents = Event::query()
            ->with('chapter')
            ->where('is_published', true)
            ->orderBy('event_date')
            ->get();

        $upcomingEvents = $allEvents
            ->filter(fn (Event $event) => $event->event_date->toDateString() >= $today)
            ->values();
        $pastEvents = $allEvents
            ->filter(fn (Event $event) => $event->event_date->toDateString() < $today)
            ->sortByDesc('event_date')
            ->values();
        $events = $upcomingEvents->concat($pastEvents);
        $nextEvent = $upcomingEvents->first();

        $stats = [
            'chapters' => $chapters->count().' Kota',
            'riders' => Member::count(),
            'next_ride' => $nextEvent?->event_date?->locale('id')->translatedFormat('d M') ?? '—',
        ];

        $user = $request->user();
        $member = $user?->member()->with('chapter')->first();
        $card = $member?->cards()->orderByDesc('id')->first();

        $forumPosts = ForumPost::query()
            ->with(['user', 'chapter'])
            ->withCount('allComments')
            ->orderByDesc('upvotes')
            ->get();

        // Vote milik user pada tiap post (untuk state panah up/down).
        $myVotesByPostId = collect();
        if ($user) {
            $myVotesByPostId = Vote::query()
                ->where('user_id', $user->id)
                ->where('votable_type', 'post')
                ->whereIn('votable_id', $forumPosts->modelKeys())
                ->pluck('value', 'votable_id');
        }

        $forumPosts = $forumPosts->map(fn (ForumPost $post) => [
            'id' => $post->id,
            'category' => $post->category,
            'categoryLabel' => ForumPost::CATEGORY_LABELS[$post->category] ?? $post->category,
            'author' => $post->user?->name ?? 'Anonim',
            'chapter' => $post->chapter?->name ?? '-',
            'time' => $post->created_at->locale('id')->diffForHumans(),
            'upvotes' => (int) $post->upvotes,
            'commentsCount' => (int) $post->all_comments_count,
            'solved' => (bool) $post->is_solved,
            'title' => $post->title,
            'body' => $post->body,
            'canManage' => $user !== null && ($user->isAdmin() || $post->user_id === $user->id),
            'myVote' => $myVotesByPostId->has($post->id) ? (int) $myVotesByPostId->get($post->id) : null,
            // Komentar hanya disematkan ke payload untuk user yang sudah login.
            'comments' => $user !== null ? $this->commentTree($post, $user) : [],
        ]);

        return view('landing', [
            'heroSlides' => $heroSlides,
            'chapters' => $chapters,
            'events' => $events,
            'stats' => $stats,
            'nextEvent' => $nextEvent,
            'member' => $member,
            'card' => $card,
            'bikeModels' => config('royalrecruite.bike_models'),
            'forumPosts' => $forumPosts,
        ]);
    }

    /**
     * Komentar top-level + balasan satu tingkat, siap render via Alpine.
     */
    private function commentTree(ForumPost $post, ?User $user): array
    {
        $format = fn (ForumComment $comment): array => [
            'id' => $comment->id,
            'author' => $comment->user?->name ?? 'Anonim',
            'time' => $comment->created_at->locale('id')->diffForHumans(),
            'body' => $comment->body,
            'edited' => (bool) $comment->is_edited,
            'canManage' => $user !== null && ($user->isAdmin() || $comment->user_id === $user->id),
            'replies' => [],
        ];

        $topLevel = $post->comments()->with(['user', 'replies.user'])->orderBy('created_at')->orderBy('id')->get();

        return $topLevel
            ->map(function (ForumComment $comment) use ($user, $format) {
                $row = $format($comment);
                $row['replies'] = $comment->replies
                    ->sortBy(fn (ForumComment $reply) => [$reply->created_at->timestamp, $reply->id])
                    ->map($format)
                    ->all();

                return $row;
            })
            ->all();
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
