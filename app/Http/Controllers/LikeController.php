<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    // Toggle like: like kalau belum, unlike kalau sudah pernah like
    public function toggle(Post $post, Request $request)
    {
        $user = $request->user();
        $existing = $post->likes()->where('user_id', $user->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $user->id]);
            $liked = true;
        }

        return back()->with('success', $liked ? 'Post disukai.' : 'Batal menyukai post.');
    }
}
