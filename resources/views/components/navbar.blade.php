@php
  $user = auth()->user();
  $aboutRoute = route('about');
  $leaderboardRoute = route('leaderboard.index');
  $profileRoute = route('profile.show');
@endphp

<header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

    <!-- Left: Logo, Nav Links & Search Bar -->
    <div class="flex items-center gap-6">
      <a href="{{ route('posts.index') }}" class="flex items-center gap-2.5 group shrink-0">
        <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white shadow-sm group-hover:bg-brand-navyDark transition">
          <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zM3.45 8.15L12 12.04l8.55-3.89L12 4.15 3.45 8.15zM5 11.23v4.61c0 2.84 3.13 5.16 7 5.16s7-2.32 7-5.16v-4.61l-7 3.18-7-3.18z"/>
          </svg>
        </div>
        <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
      </a>

      <!-- Primary Desktop Links -->
      <nav class="hidden lg:flex items-center gap-1 text-sm">
        @if($user && $user->isStaff())
          <a href="{{ route($user->isAdmin() ? 'admin.dashboard' : 'moderator.dashboard') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('admin.dashboard', 'moderator.dashboard') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
            Dashboard
          </a>
        @endif
        <a href="{{ route('posts.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('posts.*') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
          Beranda
        </a>
        <a href="{{ route('communities.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('communities.*') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
          Komunitas
        </a>
        <a href="{{ $leaderboardRoute }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('leaderboard.*') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
          Leaderboard
        </a>
        <a href="{{ $aboutRoute }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('about') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
          Tentang
        </a>

        @if($user && $user->isStaff())
          <a href="{{ route('reports.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('reports.index') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
            Moderasi
          </a>
        @endif

        @if($user && $user->isAdmin())
          <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
            Kelola User
          </a>
          <a href="{{ route('reports.all') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('reports.all') ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
            Laporan
          </a>
        @endif
      </nav>

      <!-- Search Input (Desktop) -->
      <form action="{{ route('posts.index') }}" method="GET" class="hidden xl:flex items-center relative w-64">
        @if(request('tab'))
          <input type="hidden" name="tab" value="{{ request('tab') }}">
        @endif
        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </span>
        <input type="text"
               name="q"
               value="{{ request('q') }}"
               placeholder="Cari diskusi, topik, materi..."
               class="w-full pl-9 pr-4 py-1.5 text-sm bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition text-gray-700 placeholder-gray-400">
        @if(request('q'))
          <a href="{{ route('posts.index', ['tab' => request('tab')]) }}" class="absolute right-3 text-gray-400 hover:text-gray-600 text-xs font-semibold">&times;</a>
        @endif
      </form>
    </div>

    <!-- Right: Action & Profile Trigger -->
    <div class="flex items-center gap-3">
      <!-- + Buat Post Button -->
      @if(request()->routeIs('posts.index') || request()->routeIs('communities.show'))
        <button type="button" onclick="openCreatePostModal()" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-3.5 py-2 rounded-md shadow-sm transition active:scale-[0.98] shrink-0">
          <svg class="w-4 h-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
          </svg>
          <span class="hidden sm:inline">+ Buat Post</span>
        </button>
      @else
        <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-3.5 py-2 rounded-md shadow-sm transition active:scale-[0.98] shrink-0">
          <svg class="w-4 h-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
          </svg>
          <span class="hidden sm:inline">+ Buat Post</span>
        </a>
      @endif

      <!-- Divider -->
      <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>

      <!-- User Profile Dropdown Trigger -->
      <div class="relative">
        <button id="user-menu-btn" type="button" onclick="toggleUserDropdown()" class="flex items-center gap-2 py-1 px-2 rounded-lg hover:bg-gray-100 transition focus:outline-none">
          <div class="w-8 h-8 rounded-full bg-blue-100 border border-blue-200 flex items-center justify-center font-bold text-brand-navy text-sm shadow-inner uppercase">
            {{ strtoupper(substr($user->username ?? $user->name ?? 'U', 0, 1)) }}
          </div>
          <div class="hidden sm:flex items-center gap-1 text-sm font-medium text-gray-700">
            <span>{{ $user->username ?? $user->name }}</span>
            <span class="text-xs text-gray-400">▼</span>
          </div>
        </button>

        <!-- Dropdown Menu -->
        <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-60 bg-white border border-gray-200 rounded-xl shadow-lg py-2 z-50 text-sm">
          <div class="px-4 py-2.5 border-b border-gray-100 space-y-1">
            <p class="font-bold text-gray-900 truncate">{{ $user->name }}</p>
            <p class="text-xs text-gray-500 truncate">{{ '@' . $user->username }} &bull; NIS: {{ $user->nis }}</p>
            <div class="flex items-center gap-1.5 pt-1 flex-wrap">
              <x-level-badge :level="$user->level" :points="$user->points" />
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-700 capitalize">
                {{ $user->role }}
              </span>
            </div>
          </div>

          <!-- Mobile Navigation Links -->
          <div class="lg:hidden border-b border-gray-100 py-1">
            @if($user && $user->isStaff())
              <a href="{{ route($user->isAdmin() ? 'admin.dashboard' : 'moderator.dashboard') }}" class="block px-4 py-2 text-brand-navy font-semibold hover:bg-gray-50">Dashboard</a>
            @endif
            <a href="{{ route('posts.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50">Beranda</a>
            <a href="{{ route('communities.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50">Komunitas</a>
            <a href="{{ $leaderboardRoute }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50">Leaderboard</a>
            <a href="{{ $aboutRoute }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-50">Tentang</a>
          </div>

          <a href="{{ $profileRoute }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
            <span>👤</span>
            <span>Profil</span>
          </a>

          <a href="{{ route('password.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
            <span>🔒</span>
            <span>Ubah Password</span>
          </a>

          @if($user && $user->isStaff())
            <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
              <span>🚩</span>
              <span>Moderasi Laporan</span>
            </a>
          @endif

          @if($user && $user->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
              <span>👥</span>
              <span>Kelola User</span>
            </a>
            <a href="{{ route('reports.all') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
              <span>📊</span>
              <span>Semua Laporan</span>
            </a>
          @endif

          <div class="border-t border-gray-100 my-1"></div>

          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 transition text-left">
              <span>🚪</span>
              <span>Keluar (Logout)</span>
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>
</header>

@once
  @push('scripts')
    <script>
      function toggleUserDropdown() {
        const menu = document.getElementById('user-dropdown-menu');
        if (menu) menu.classList.toggle('hidden');
      }

      document.addEventListener('click', function(e) {
        const btn = document.getElementById('user-menu-btn');
        const menu = document.getElementById('user-dropdown-menu');
        if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
          menu.classList.add('hidden');
        }
      });
    </script>
  @endpush
@endonce
