@extends('layouts.app')

@section('title', 'Jelajahi Komunitas - ForumSiswa')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
    
    <!-- Page Header Banner -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-8 text-white mb-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="max-w-2xl">
        <span class="bg-amber-400/20 text-amber-300 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full border border-amber-300/30">
          DATA MASTER KOMUNITAS
        </span>
        <h1 class="text-3xl font-bold mt-3 mb-2">Jelajahi Komunitas Sekolah</h1>
        <p class="text-blue-100 text-sm leading-relaxed">
          Temukan ruang diskusi yang sesuai dengan minat, hobi, dan keahlianmu. Bergabunglah dengan berbagai komunitas untuk saling berbagi materi, tips ujian, dan proyek sekolah.
        </p>
      </div>

      @if(auth()->user()->isAdmin())
        <div class="shrink-0 bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 text-right">
          <p class="text-xs text-blue-200 mb-2">Mode Administrator</p>
          <a href="{{ route('communities.create') }}" class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-bold text-sm px-4 py-2 rounded-lg transition shadow-md">
            <span class="material-symbols-outlined text-base">add_circle</span>
            <span>Tambah Komunitas Baru</span>
          </a>
        </div>
      @endif
    </div>

    <!-- Filter & Sort Bar -->
    <form method="GET" action="{{ route('communities.index') }}" class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm mb-6 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
      <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama komunitas..."
             class="flex-1 text-sm bg-gray-50 border border-gray-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">

      <select name="sort" class="text-sm bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-navy">
        <option value="name" @selected(($sortKey ?? 'name') === 'name')>Urutkan: Nama</option>
        <option value="members" @selected(($sortKey ?? '') === 'members')>Urutkan: Jumlah Anggota</option>
        <option value="posts" @selected(($sortKey ?? '') === 'posts')>Urutkan: Jumlah Diskusi</option>
        <option value="newest" @selected(($sortKey ?? '') === 'newest')>Urutkan: Terbaru</option>
      </select>

      <select name="dir" class="text-sm bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-brand-navy">
        <option value="asc" @selected(($dir ?? 'asc') === 'asc')>Naik (A-Z / Terkecil)</option>
        <option value="desc" @selected(($dir ?? '') === 'desc')>Turun (Z-A / Terbanyak)</option>
      </select>

      <button type="submit" class="bg-brand-navy hover:bg-brand-navyDark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
        Terapkan
      </button>
    </form>

    <!-- Community Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($communities as $comm)
        @php
          $isMember = (bool) ($comm->joined ?? false);
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md hover:border-gray-300 transition p-6 flex flex-col justify-between">
          <div>
            <div class="flex items-start justify-between mb-4">
              <div class="w-14 h-14 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-3xl shadow-inner">
                {{ $comm->icon ?: '💬' }}
              </div>

              <div class="flex items-center gap-1.5 text-xs text-gray-500">
                <span class="inline-flex items-center gap-1 bg-gray-50 px-2.5 py-1 rounded-md border border-gray-200">
                  <span class="material-symbols-outlined text-sm text-brand-navy">group</span>
                  <strong>{{ $comm->members_count }}</strong>
                </span>
                <span class="inline-flex items-center gap-1 bg-gray-50 px-2.5 py-1 rounded-md border border-gray-200">
                  <span class="material-symbols-outlined text-sm text-amber-500">forum</span>
                  <strong>{{ $comm->posts_count }}</strong>
                </span>
              </div>
            </div>

            <h3 class="text-lg font-bold text-brand-navy mb-1.5 hover:text-blue-700">
              <a href="{{ route('communities.show', $comm) }}">{{ $comm->name }}</a>
            </h3>

            <p class="text-sm text-gray-600 line-clamp-3 leading-relaxed mb-4">
              {{ $comm->description }}
            </p>
          </div>

          <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
            <a href="{{ route('communities.show', $comm) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-navy hover:text-blue-800">
              <span>Buka Diskusi</span>
              <span class="material-symbols-outlined text-base">arrow_forward</span>
            </a>

            <div class="flex items-center gap-2">
              <form action="{{ route('communities.join', $comm) }}" method="POST">
                @csrf
                @if($isMember)
                  <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-brand-navy bg-blue-50 border border-blue-200 rounded-lg hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 transition">
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span>Tergabung</span>
                  </button>
                @else
                  <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-bold text-brand-navy bg-yellow-500 hover:bg-yellow-600 rounded-lg shadow-sm transition">
                    <span class="material-symbols-outlined text-sm">add</span>
                    <span>+ Gabung</span>
                  </button>
                @endif
              </form>

              @if(auth()->user()->isAdmin())
                <div class="flex items-center gap-1 pl-2 border-l border-gray-200">
                  <a href="{{ route('communities.edit', $comm) }}" class="p-1.5 text-gray-500 hover:text-brand-navy hover:bg-gray-100 rounded-lg transition" title="Edit Komunitas">
                    <span class="material-symbols-outlined text-base">edit</span>
                  </a>
                  <form action="{{ route('communities.destroy', $comm) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus komunitas {{ $comm->name }}? Semua diskusi di dalamnya akan ikut terhapus!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus Komunitas">
                      <span class="material-symbols-outlined text-base">delete</span>
                    </button>
                  </form>
                </div>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    @if($communities->hasPages())
      <div class="mt-6">
        {{ $communities->links() }}
      </div>
    @endif

  </div>
@endsection
