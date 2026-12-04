<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Post;
use App\Services\KarmaPointService;
use App\Support\DbContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    // Feed post dari komunitas yang diikuti siswa & filter feed
    public function index(Request $request)
    {
        $user = $request->user();
        $userId = $user ? $user->id : null;

        $myCommunities = $user ? $user->communities()->withCount('members')->get() : collect();
        $communityIds = $myCommunities->pluck('id');
        $allCommunities = Community::withCount(['members', 'posts'])->get();

        $query = Post::query()
            ->with(['user:id,name,username,role,points', 'community:id,name,icon'])
            ->withCount(['comments', 'likes'])
            ->when($userId, fn ($q) => $q->withExists(['likes as liked_by_me' => fn ($sub) => $sub->where('user_id', $userId)]));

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

        if ($request->filled('community')) {
            $query->where('community_id', $request->integer('community'));
        }

        if ($tab === 'mengikuti') {
            if ($communityIds->isNotEmpty()) {
                $query->whereIn('community_id', $communityIds);
            } else {
                $query->whereIn('community_id', [0]);
            }
        } elseif ($tab === 'diskusi_saya') {
            $query->where('user_id', $userId);
        }

        if ($tab === 'populer' || $request->input('sort') === 'popular') {
            $query->orderByDesc('likes_count')->orderByDesc('comments_count')->latest();
        } else {
            $query->latest();
        }

        $posts = $query->paginate(10)->withQueryString();

        return view('posts.index', compact(
            'posts',
            'myCommunities',
            'allCommunities',
            'tab',
            'search'
        ));
    }

    // Siswa membuat post baru di sebuah komunitas
    public function store(Request $request, Community $community)
    {
        if (! $community->exists && $request->filled('community_id')) {
            $community = Community::findOrFail($request->input('community_id'));
        }

        Gate::authorize('create', [Post::class, $community]);

        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $community->posts()->create([
            'user_id' => $request->user()->id,
            'content' => $validated['content'],
        ]);

        return back()->with('success', 'Post berhasil dibuat.');
    }

    // Detail post + komentar dengan eager loading
    public function show(Request $request, Post $post)
    {
        $userId = $request->user() ? $request->user()->id : null;

        $post->load([
            'user:id,name,username,role,points',
            'community:id,name,icon',
            'comments' => function ($query) {
                $query->whereNull('parent_id')->with([
                    'user:id,name,username,role,points',
                    'likes',
                    'replies.user:id,name,username,role,points',
                    'replies.likes',
                ]);
            },
        ]);

        $counts = ['likes'];
        if ($userId) {
            $counts['likes as liked_by_me'] = fn ($q) => $q->where('user_id', $userId);
        }
        $post->loadCount($counts);

        return view('posts.show', compact('post'));
    }

    public function destroy(Request $request, Post $post, KarmaPointService $karma)
    {
        Gate::authorize('delete', $post);

        $via = $request->user()->id === $post->user_id ? 'owner_delete' : 'staff_delete';
        DbContext::run($request->user()->id, $via, function () use ($post, $via, $karma) {
            if ($via === 'staff_delete') {
                $karma->penalizePostTakedown($post);
            }

            $post->delete();
        });

        return redirect()->route('posts.index')
            ->with('status', 'Post dihapus.')
            ->with('success', 'Post berhasil dihapus.');
    }
}
