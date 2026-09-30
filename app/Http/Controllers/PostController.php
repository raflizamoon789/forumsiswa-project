<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Feed post dari komunitas yang diikuti siswa & filter feed
    public function index(Request $request)
    {
        $user = $request->user();
        $myCommunities = $user ? $user->communities()->withCount('members')->get() : collect();
        $communityIds = $myCommunities->pluck('id');
        $allCommunities = Community::withCount(['members', 'posts'])->get();

        $query = Post::with(['user', 'community', 'likes'])
            ->withCount(['comments', 'likes']);

        $tab = $request->query('tab', 'terbaru');
        $search = $request->query('q');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('username', 'like', "%{$search}%")
                         ->orWhere('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('community', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($tab === 'mengikuti') {
            if ($communityIds->isNotEmpty()) {
                $query->whereIn('community_id', $communityIds);
            } else {
                $query->whereIn('community_id', [0]);
            }
        } elseif ($tab === 'diskusi_saya') {
            $query->where('user_id', $user->id);
        }

        if ($tab === 'populer') {
            $query->orderByDesc('likes_count')->orderByDesc('comments_count')->latest();
        } else {
            $query->latest();
        }

        $posts = $query->paginate(10)->withQueryString();

        $userPostCount = $user ? $user->posts()->count() : 0;
        $userLikeCount = $user ? $user->likes()->count() : 0;
        $userXp = ($userPostCount * 50) + ($userLikeCount * 10) + 250;
        $userLevel = (int) floor($userXp / 300) + 1;

        return view('posts.index', compact(
            'posts',
            'myCommunities',
            'allCommunities',
            'tab',
            'search',
            'userXp',
            'userLevel'
        ));
    }

    // Siswa membuat post baru di sebuah komunitas
    public function store(Request $request, Community $community)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $community->posts()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Post berhasil dibuat.');
    }

    // Detail post + komentar
    public function show(Post $post)
    {
        $post->load('user', 'community', 'comments.user');
        return view('posts.show', compact('post'));
    }

    public function destroy(Post $post, Request $request)
    {
        // hanya pemilik post atau admin yang boleh hapus
        abort_unless($post->user_id === $request->user()->id || $request->user()->isAdmin(), 403);

        $post->delete();
        return back()->with('success', 'Post berhasil dihapus.');
    }
}
