<?php

namespace App\Http\Controllers;

use App\Models\Community;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    // Daftar komunitas publik / kelola komunitas (Admin) dengan eager loading, sorting & pagination
    public function index(Request $request)
    {
        $user = $request->user();

        $sortMap = [
            'name'    => 'name',
            'members' => 'members_count',
            'posts'   => 'posts_count',
            'newest'  => 'created_at',
        ];
        $sortKey = array_key_exists($request->query('sort'), $sortMap)
            ? $request->query('sort')
            : 'name';
        $sortColumn = $sortMap[$sortKey];
        $dir = in_array($request->query('dir'), ['asc', 'desc'], true)
            ? $request->query('dir')
            : 'asc';

        $communities = Community::query()
            ->withCount(['members', 'posts'])
            ->when($user, fn ($q) => $q->withExists(['members as joined' => fn ($sub) => $sub->where('users.id', $user->id)]))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%' . $request->input('q') . '%'))
            ->orderBy($sortColumn, $dir)
            ->orderBy('id', $dir)
            ->paginate(12)
            ->withQueryString();

        return view('communities.index', compact('communities', 'sortKey', 'dir'));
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

    // Detail komunitas + daftar post di dalamnya dengan eager loading
    public function show(Community $community, Request $request)
    {
        $community->loadCount(['members', 'posts']);

        $tab = $request->query('tab', 'terbaru');
        $query = $community->posts()
            ->with([
                'user:id,name,username,role,points',
                'community:id,name,icon',
            ])
            ->withCount(['comments', 'likes'])
            ->when($request->user(), fn ($q) => $q->withExists(['likes as liked_by_me' => fn ($sub) => $sub->where('user_id', $request->user()->id)]));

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

        return view('communities.show', compact(
            'community',
            'posts',
            'isJoined',
            'myCommunities',
            'allCommunities',
            'tab'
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
