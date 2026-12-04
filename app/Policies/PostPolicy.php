<?php

namespace App\Policies;

use App\Models\Community;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /** Hanya anggota komunitas yang boleh membuat post. Pemanggilan: [Post::class, $community] */
    public function create(User $user, Community $community): bool
    {
        return $user->communities()->whereKey($community->id)->exists();
    }

    /** Pemilik post, moderator, atau admin. */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->isStaff();
    }

    /** Tidak boleh melaporkan post sendiri, dan tidak boleh melapor dua kali selagi belum selesai. */
    public function report(User $user, Post $post): bool
    {
        if ($user->id === $post->user_id) {
            return false;
        }

        return ! $post->reports()
            ->where('reported_by', $user->id)
            ->where('status', '!=', 'resolved')
            ->exists();
    }
}
