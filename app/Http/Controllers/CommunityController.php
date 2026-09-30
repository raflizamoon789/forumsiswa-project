<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    // Daftar komunitas publik / kelola komunitas (Admin)
    public function index()
    {
        $communities = Community::withCount('members', 'posts')->get();
        return view('communities.index', compact('communities'));
    }

    public function create()
    {
        return view('communities.create');
    }

    // Admin menambah komunitas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:communities,name',
            'description' => 'required|string|max:200',
            'icon' => 'required|string|max:50',
        ]);

        Community::create($validated);

        return redirect()->route('communities.index')->with('success', 'Komunitas berhasil ditambahkan.');
    }

    // Detail komunitas + daftar post di dalamnya
    public function show(Community $community, Request $request)
    {
        $community->loadCount(['members', 'posts']);

        $tab = $request->query('tab', 'terbaru');
        $query = $community->posts()
            ->with(['user', 'community', 'likes'])
            ->withCount(['comments', 'likes']);

        if ($tab === 'populer') {
            $query->orderByDesc('likes_count')->orderByDesc('comments_count')->latest();
        } elseif ($tab === 'belum_terjawab') {
            $query->has('comments', '=', 0)->latest();
        } else {
            $query->latest();
        }

        $posts = $query->paginate(10)->withQueryString();

        $user = $request->user();
        $isJoined = $user ? $user->communities()->where('communities.id', $community->id)->exists() : false;
        $myCommunities = $user ? $user->communities()->withCount('members')->get() : collect();
        $allCommunities = Community::withCount('members')->get();

        $userPostCount = $user ? $user->posts()->count() : 0;
        $userLikeCount = $user ? $user->likes()->count() : 0;
        $userXp = ($userPostCount * 50) + ($userLikeCount * 10) + 250;
        $userLevel = (int) floor($userXp / 300) + 1;

        return view('communities.show', compact(
            'community',
            'posts',
            'isJoined',
            'myCommunities',
            'allCommunities',
            'tab',
            'userXp',
            'userLevel'
        ));
    }

    public function edit(Community $community)
    {
        return view('communities.edit', compact('community'));
    }

    public function update(Request $request, Community $community)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:communities,name,' . $community->id,
            'description' => 'required|string|max:200',
            'icon' => 'required|string|max:50',
        ]);

        $community->update($validated);

        return redirect()->route('communities.index')->with('success', 'Komunitas berhasil diperbarui.');
    }

    public function destroy(Community $community)
    {
        $community->delete();
        return redirect()->route('communities.index')->with('success', 'Komunitas berhasil dihapus.');
    }

    // Siswa bergabung / keluar dari komunitas (toggle)
    public function join(Community $community, Request $request)
    {
        $user = $request->user();
        $alreadyJoined = $user->communities()->where('communities.id', $community->id)->exists();

        if ($alreadyJoined) {
            $user->communities()->detach($community->id);
            return back()->with('success', 'Kamu telah keluar dari komunitas ' . $community->name);
        }

        $user->communities()->syncWithoutDetaching([$community->id]);
        return back()->with('success', 'Berhasil bergabung ke komunitas ' . $community->name);
    }
}
