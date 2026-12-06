<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ForumPost;
use App\Models\MemberNotice;
use Illuminate\Http\Request;

class ForumDispatchController extends Controller
{
    public function index()
    {
        return view('admin.forum', [
            'posts' => ForumPost::query()
                ->with(['user', 'chapter'])
                ->orderByDesc('is_pinned')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function pin(ForumPost $post)
    {
        $post->update(['is_pinned' => ! $post->is_pinned]);

        return redirect()->route('admin.forum.index')->with('status', $post->is_pinned
            ? 'Post "'.$post->title.'" disematkan di forum.'
            : 'Sematan post "'.$post->title.'" dilepas.');
    }

    public function flag(ForumPost $post)
    {
        $post->update(['is_flagged' => ! $post->is_flagged]);

        return redirect()->route('admin.forum.index')->with('status', $post->is_flagged
            ? 'Post "'.$post->title.'" ditandai pelanggaran.'
            : 'Tanda pelanggaran pada post "'.$post->title.'" dilepas.');
    }

    public function officialReply(Request $request, ForumPost $post)
    {
        $data = $request->validate([
            'official_reply' => ['required', 'string', 'max:2000'],
        ]);

        $post->update($data);

        return redirect()
            ->route('admin.forum.index')
            ->with('status', 'Jawaban resmi admin ditambahkan ke utas "'.$post->title.'".');
    }

    public function destroy(ForumPost $post)
    {
        $title = $post->title;
        $authorId = $post->user_id;

        $post->delete();

        // Tell the author their post is gone. Self-deletion needs no notice.
        if ($authorId !== null && $authorId !== auth()->id()) {
            MemberNotice::create([
                'user_id' => $authorId,
                'type' => MemberNotice::TYPE_FORUM_POST_DELETED,
                'title' => 'Post Forum Dihapus',
                'body' => 'Post "'.$title.'" Anda dihapus dari forum oleh pengurus.',
            ]);
        }

        return redirect()
            ->route('admin.forum.index')
            ->with('status', 'Konten "'.$title.'" dihapus dari forum.');
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Announcement::create([
            'user_id' => $request->user()->id,
            'title' => $data['title'],
            'body' => $data['body'],
            'is_pinned' => true,
            'published_at' => now(),
        ]);

        return redirect()
            ->route('admin.forum.index')
            ->with('status', 'Pengumuman resmi diterbitkan dan disematkan di Kabar Komunitas.');
    }
}
