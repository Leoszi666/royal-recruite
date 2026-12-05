<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForumPostController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', 'in:'.implode(',', ForumPost::CATEGORIES)],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $member = $request->user()->member()->first();

        ForumPost::create([
            ...$data,
            'user_id' => $request->user()->id,
            'chapter_id' => $member?->chapter_id,
        ]);

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Postingan forum berhasil dipublikasikan.');
    }

    public function update(Request $request, ForumPost $post)
    {
        $this->authorize('update', $post);

        $data = $request->validate([
            'category' => ['required', 'in:'.implode(',', ForumPost::CATEGORIES)],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $post->update($data);

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Postingan forum berhasil diperbarui.');
    }

    public function destroy(Request $request, ForumPost $post)
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Postingan forum berhasil dihapus.');
    }

    /**
     * Toggle an upvote or a downvote. The upvotes column is a live counter.
     * No vote: make a row and add the value. Same vote: delete the row and
     * subtract the value. Direction change: update the row and add double
     * the value. A transaction with lockForUpdate stops lost updates when
     * users vote at the same time.
     */
    public function vote(Request $request, ForumPost $post)
    {
        $data = $request->validate([
            'value' => ['required', 'integer', 'in:1,-1'],
        ]);
        $value = (int) $data['value'];

        $result = DB::transaction(function () use ($request, $post, $value) {
            $post = ForumPost::query()->whereKey($post->getKey())->lockForUpdate()->firstOrFail();

            $vote = $post->votes()->where('user_id', $request->user()->id)->first();

            if (! $vote) {
                $post->votes()->create(['user_id' => $request->user()->id, 'value' => $value]);
                $myVote = $value;
                $delta = $value;
            } elseif ((int) $vote->value === $value) {
                $vote->delete();
                $myVote = null;
                $delta = -$value;
            } else {
                $vote->update(['value' => $value]);
                $myVote = $value;
                $delta = 2 * $value;
            }

            $post->upvotes = max(0, (int) $post->upvotes + $delta);
            $post->save();

            return ['upvotes' => (int) $post->upvotes, 'myVote' => $myVote];
        });

        if ($request->wantsJson()) {
            return response()->json($result);
        }

        return redirect()->to(route('home').'#faq');
    }
}
