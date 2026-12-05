<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use Illuminate\Http\Request;

class ForumCommentController extends Controller
{
    public function store(Request $request, ForumPost $post)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'parent_id' => [
                'nullable',
                'integer',
                'exists:forum_comments,id,forum_post_id,'.$post->id,
            ],
        ]);

        ForumComment::create([
            'forum_post_id' => $post->id,
            'user_id' => $request->user()->id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => $data['body'],
        ]);

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Komentar berhasil dikirim.');
    }

    public function update(Request $request, ForumComment $comment)
    {
        $this->authorize('update', $comment);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment->update([...$data, 'is_edited' => true]);

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Komentar berhasil diperbarui.');
    }

    public function destroy(Request $request, ForumComment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()
            ->to(route('home').'#faq')
            ->with('status', 'Komentar berhasil dihapus.');
    }
}
