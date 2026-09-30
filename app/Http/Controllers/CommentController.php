<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Post $post, \App\Models\Comment $comment, Request $request)
    {
        abort_unless($comment->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $comment->delete();
        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
