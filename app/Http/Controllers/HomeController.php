<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Event;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\Member;
use App\Models\MemberNotice;
use App\Models\MembershipCard;
use App\Models\RenewalRequest;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $heroSlides = collect(config('royalrecruite.hero_slides'))
            ->map(fn (array $slide) => (object) $slide);

        $chapters = Chapter::query()
            ->where('is_active', true)
            ->with('members.user')
            ->orderBy('name')
            ->get()
            // Display order on the landing grid: admin profile first,
            // then leadership, plain members last.
            ->each(fn (Chapter $chapter) => $chapter->setRelation('members', $chapter->members
                ->sortBy(fn (Member $rider) => [
                    $rider->isAdminProfile() ? 0 : (Member::JABATAN_RANK[$rider->jabatan] ?? 99),
                    $rider->name,
                ])
                ->values()));

        // The slider shows all published rides. Upcoming rides come first
        // in date order. Past rides follow, newest first. No ride is omitted.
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
        $this->autoRenewPengurus($user, $member);
        $card = $member?->cards()->orderByDesc('id')->first();
        $pendingRenewal = $member?->renewalRequests()
            ->where('status', RenewalRequest::STATUS_PENDING)
            ->first();
        $registrationPayment = $member?->registrationPayments()
            ->orderByDesc('id')
            ->first();

        $forumPosts = ForumPost::query()
            ->with(['user', 'chapter'])
            ->withCount('allComments')
            ->orderByDesc('upvotes')
            ->get();

        // Get the user votes for each post. This sets the up and down arrow state.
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
            // Attach comments to the payload only for logged-in users.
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
            'pendingRenewal' => $pendingRenewal,
            'registrationPayment' => $registrationPayment,
            'registrationFee' => config('royalrecruite.registration_fee'),
            'bikeModels' => config('royalrecruite.bike_models'),
            'forumPosts' => $forumPosts,
        ]);
    }

    /**
     * Pengurus benefit: their card renews itself. Whenever the latest card
     * expires within a month (or has already lapsed), the system extends it
     * by one year and drops a notice — no payment proof needed.
     */
    private function autoRenewPengurus(?User $user, ?Member $member): void
    {
        if (! $user?->isAdmin() || ! $member) {
            return;
        }

        $card = $member->cards()->orderByDesc('id')->first();

        if (! $card || $card->expired_at->gt(now()->addMonth())) {
            return;
        }

        // Same base rule as the manual renewal: a still valid card extends
        // from its own expiry date, a lapsed one starts from today.
        $base = $card->expired_at->isFuture() ? $card->expired_at : now();

        $card->update([
            'expired_at' => $base->copy()->addYear(),
            'status' => MembershipCard::STATUS_ACTIVE,
        ]);

        if ($member->user_id) {
            MemberNotice::create([
                'user_id' => $member->user_id,
                'type' => MemberNotice::TYPE_RENEWAL_AUTO,
                'title' => 'Perpanjangan Otomatis',
                'body' => 'Membership '.$member->member_code.' diperpanjang otomatis hingga '.$card->expired_at->translatedFormat('d F Y').'. Terima kasih atas dedikasi Anda sebagai pengurus.',
            ]);
        }
    }

    /**
     * Build top-level comments with one reply level. Alpine renders this data.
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

}
