@extends('layouts.app')

@section('title', 'Kelola User - ForumSiswa')

@section('content')
  @php
    $sortUrl = function (string $col) use ($sort, $dir) {
        $nextDir = ($sort === $col && $dir === 'asc') ? 'desc' : 'asc';
        return route('admin.users.index', array_merge(request()->query(), ['sort' => $col, 'dir' => $nextDir]));
    };
    $sortIcon = function (string $col) use ($sort, $dir) {
        if ($sort !== $col) return '';
        return $dir === 'asc' ? ' ↑' : ' ↓';
    };
  @endphp

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-brand-navy">Kelola Pengguna</h1>
        <p class="text-sm text-gray-600">Daftar akun siswa, moderator, dan administrator ForumSiswa.</p>
      </div>
      <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-bold text-sm px-4 py-2.5 rounded-lg shadow-sm transition shrink-0">
        <span>+ Tambah User</span>
      </a>
    </div>

    <!-- Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <x-stat-card label="Total Siswa" :value="number_format($roleCounts['siswa'] ?? 0)" icon="🎓" />
      <x-stat-card label="Total Moderator" :value="number_format($roleCounts['moderator'] ?? 0)" icon="🛡️" />
      <x-stat-card label="Total Admin" :value="number_format($roleCounts['admin'] ?? 0)" icon="⚙️" />
    </div>

    <!-- Search & Filter -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIS, username, atau email..."
             class="flex-1 text-sm bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">

      <select name="role" class="text-sm bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-navy">
        <option value="">Semua Role</option>
        <option value="siswa" @selected(request('role') === 'siswa')>Siswa</option>
        <option value="moderator" @selected(request('role') === 'moderator')>Moderator</option>
        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
      </select>

      @if(request('sort'))
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="dir" value="{{ $dir }}">
      @endif

      <button type="submit" class="bg-brand-navy hover:bg-brand-navyDark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        Cari / Filter
      </button>

      @if(request('q') || request('role'))
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-800 px-2 py-2 text-center">
          Reset
        </a>
      @endif
    </form>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-3">ID</th>
              <th class="px-4 py-3"><a href="{{ $sortUrl('name') }}" class="hover:text-brand-navy">Nama{{ $sortIcon('name') }}</a></th>
              <th class="px-4 py-3"><a href="{{ $sortUrl('nis') }}" class="hover:text-brand-navy">NIS{{ $sortIcon('nis') }}</a></th>
              <th class="px-4 py-3">Username</th>
              <th class="px-4 py-3">Email</th>
              <th class="px-4 py-3"><a href="{{ $sortUrl('role') }}" class="hover:text-brand-navy">Role{{ $sortIcon('role') }}</a></th>
              <th class="px-4 py-3"><a href="{{ $sortUrl('points') }}" class="hover:text-brand-navy">Poin{{ $sortIcon('points') }}</a></th>
              <th class="px-4 py-3 text-center">Post</th>
              <th class="px-4 py-3 text-center">Komunitas</th>
              <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($users as $u)
              <tr class="hover:bg-gray-50 transition">
                <td class="px-4 py-3 text-gray-500 text-xs">{{ $u->id }}</td>
                <td class="px-4 py-3 font-semibold text-gray-900">{{ $u->name }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $u->nis }}</td>
                <td class="px-4 py-3 text-gray-700">{{ '@' . $u->username }}</td>
                <td class="px-4 py-3 text-gray-600 text-xs">{{ $u->email }}</td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 text-xs rounded-full font-medium capitalize {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : ($u->role === 'moderator' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700') }}">
                    {{ $u->role }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <x-level-badge :level="$u->level" :points="$u->points" />
                </td>
                <td class="px-4 py-3 text-center text-gray-700">{{ $u->posts_count }}</td>
                <td class="px-4 py-3 text-center text-gray-700">{{ $u->communities_count }}</td>
                <td class="px-4 py-3 text-right">
                  <div class="inline-flex items-center gap-2">
                    <a href="{{ route('admin.users.edit', $u) }}" class="text-xs font-semibold text-brand-navy hover:underline">Ubah</a>
                    @if(! $u->is(auth()->user()))
                      <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user {{ $u->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-700">Hapus</button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="px-4 py-8 text-center text-gray-500">Tidak ada pengguna ditemukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    @if($users->hasPages())
      <div>
        {{ $users->links() }}
      </div>
    @endif
  </div>
@endsection
