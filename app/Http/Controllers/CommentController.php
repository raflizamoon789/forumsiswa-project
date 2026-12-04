<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Services\KarmaPointService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
            'parent_id' => 'nullable|exists:comments,id',
        ]);

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Post $post, Comment $comment, Request $request, KarmaPointService $karma)
    {
        Gate::authorize('delete', $comment);

        $isStaffTakedown = $request->user()->isStaff() && $request->user()->id !== $comment->user_id;

        DB::transaction(function () use ($comment, $isStaffTakedown, $karma) {
            if ($isStaffTakedown) {
                $karma->penalizeCommentTakedown($comment);
            }

            $comment->delete();
        });

        return back()->with('success', 'Komentar berhasil dihapus.');
    }

    public function toggleLike(Comment $comment)
    {
        $like = $comment->likes()->where('user_id', auth()->id())->first();
        if ($like) {
            $like->delete();
        } else {
            try {
                $comment->likes()->create(['user_id' => auth()->id()]);
            } catch (UniqueConstraintViolationException $e) {
                // Permintaan bersamaan: abaikan duplikat
            }
        }

        return back();
    }
}
