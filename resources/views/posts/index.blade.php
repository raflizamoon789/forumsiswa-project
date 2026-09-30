<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Dashboard Siswa - ForumSiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              navy: '#1E3A8A',
              navyDark: '#172554',
              navyLight: '#EFF6FF',
              yellow: '#F59E0B',
              yellowHover: '#D97706',
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    [x-cloak] { display: none !important; }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

  <!-- Toast Notification (Flash Message) -->
  @if(session('success'))
    <div id="flash-toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
      </svg>
      <span class="text-sm font-medium">{{ session('success') }}</span>
      <button onclick="document.getElementById('flash-toast').remove()" class="text-emerald-200 hover:text-white text-sm ml-2">&times;</button>
    </div>
  @endif

  @if(session('error') || $errors->any())
    <div id="flash-toast-err" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
      <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
      </svg>
      <span class="text-sm font-medium">{{ session('error') ?? $errors->first() }}</span>
      <button onclick="document.getElementById('flash-toast-err').remove()" class="text-rose-200 hover:text-white text-sm ml-2">&times;</button>
    </div>
  @endif

  <!-- 1. Top Navbar (Sticky) -->
  <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      
      <!-- Left: Logo & Search Bar -->
      <div class="flex items-center gap-8">
        <a href="{{ route('posts.index') }}" class="flex items-center gap-2.5 group">
          <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white shadow-sm group-hover:bg-brand-navyDark transition">
            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zM3.45 8.15L12 12.04l8.55-3.89L12 4.15 3.45 8.15zM5 11.23v4.61c0 2.84 3.13 5.16 7 5.16s7-2.32 7-5.16v-4.61l-7 3.18-7-3.18z"/>
            </svg>
          </div>
          <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
        </a>

        <!-- Search Input (Desktop) -->
        <form action="{{ route('posts.index') }}" method="GET" class="hidden md:flex items-center relative w-72 lg:w-96">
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
      <div class="flex items-center gap-4">
        <!-- + Buat Post Button -->
        <button onclick="openCreatePostModal()" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-4 py-2 rounded-md shadow-sm transition active:scale-[0.98]">
          <svg class="w-4 h-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
          </svg>
          <span>+ Buat Post</span>
        </button>

        <!-- Notification Bell -->
        <button class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-full transition relative" title="Notifikasi">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
          </svg>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
        </button>

        <!-- Divider -->
        <div class="h-6 w-px bg-gray-200"></div>

        <!-- User Profile Dropdown Trigger -->
        <div class="relative">
          <button id="user-menu-btn" onclick="toggleUserDropdown()" class="flex items-center gap-2.5 py-1 px-2 rounded-lg hover:bg-gray-100 transition focus:outline-none">
            <!-- Avatar with User Initial -->
            <div class="w-8 h-8 rounded-full bg-blue-100 border border-blue-200 flex items-center justify-center font-bold text-brand-navy text-sm shadow-inner uppercase">
              {{ strtoupper(substr(auth()->user()->username ?? auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="flex items-center gap-1 text-sm font-medium text-gray-700">
              <span>{{ auth()->user()->username ?? auth()->user()->name }}</span>
              <span class="text-xs text-gray-400">▼</span>
            </div>
          </button>

          <!-- Dropdown Menu -->
          <div id="user-dropdown-menu" class="hidden absolute right-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-lg py-2 z-50 text-sm">
            <div class="px-4 py-2 border-b border-gray-100">
              <p class="font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
              <p class="text-xs text-gray-500 truncate">@ {{ auth()->user()->username }} • NIS: {{ auth()->user()->nis }}</p>
              <span class="inline-flex mt-1 items-center px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 text-brand-navy border border-blue-200 capitalize">
                Role: {{ auth()->user()->role }}
              </span>
            </div>

            <a href="{{ route('posts.index', ['tab' => 'diskusi_saya']) }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
              <span>Diskusi Saya</span>
            </a>

            @if(auth()->user()->isAdmin())
              <a href="{{ route('communities.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                <span>Kelola Komunitas (Admin)</span>
              </a>
              <a href="{{ route('reports.all') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Semua Laporan (Admin)</span>
              </a>
            @endif

            @if(auth()->user()->isModerator() || auth()->user()->isAdmin())
              <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                <span>Antrean Laporan (Mod)</span>
              </a>
            @endif

            <div class="border-t border-gray-100 my-1"></div>

            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 transition text-left">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Keluar (Logout)</span>
              </button>
            </form>
          </div>
        </div>

      </div>

    </div>
  </header>

  <!-- 3-Column Main Layout -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-1">
    <div class="flex flex-col lg:flex-row gap-6 items-start">

      <!-- 2. Left Sidebar (Menu & Communities - 250px wide) -->
      <aside class="w-full lg:w-[250px] flex-shrink-0 space-y-4">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
          
          <!-- Section 1: MENU -->
          <div class="mb-6">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 px-3">
              MENU
            </p>
            <nav class="space-y-1">
              <!-- Beranda -->
              @php
                $isBeranda = !request('tab') || request('tab') === 'terbaru';
                $isPopuler = request('tab') === 'populer';
                $isDiskusiSaya = request('tab') === 'diskusi_saya';
              @endphp

              <a href="{{ route('posts.index', ['tab' => 'terbaru']) }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ $isBeranda ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }} text-sm transition">
                <svg class="w-4 h-4 {{ $isBeranda ? 'text-brand-navy' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span>Beranda</span>
              </a>

              <!-- Populer -->
              <a href="{{ route('posts.index', ['tab' => 'populer']) }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ $isPopuler ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }} text-sm transition">
                <svg class="w-4 h-4 {{ $isPopuler ? 'text-brand-navy' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path>
                </svg>
                <span>Populer</span>
              </a>

              <!-- Diskusi Saya -->
              <a href="{{ route('posts.index', ['tab' => 'diskusi_saya']) }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ $isDiskusiSaya ? 'bg-blue-50 text-brand-navy font-semibold' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }} text-sm transition">
                <svg class="w-4 h-4 {{ $isDiskusiSaya ? 'text-brand-navy' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
                <span>Diskusi Saya</span>
              </a>
            </nav>
          </div>

          <!-- Section 2: KOMUNITAS SAYA -->
          <div>
            <div class="flex items-center justify-between mb-2 px-3">
              <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">
                KOMUNITAS SAYA
              </p>
              <a href="{{ route('communities.index') }}" class="text-xs text-blue-800 hover:underline font-medium">Lihat Semua</a>
            </div>
            
            <nav class="space-y-1">
              @php
                $displayCommunities = $myCommunities->isNotEmpty() ? $myCommunities : $allCommunities->take(5);
              @endphp

              @forelse($displayCommunities as $comm)
                <a href="{{ route('communities.show', $comm) }}" class="flex items-center justify-between px-3 py-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-50 text-sm font-medium transition group">
                  <div class="flex items-center gap-2.5 truncate">
                    <span class="text-base">{{ $comm->icon ?: '💬' }}</span>
                    <span class="truncate">{{ $comm->name }}</span>
                  </div>
                  <span class="text-xs text-gray-400 group-hover:text-gray-500">{{ $comm->members_count ?? $comm->members()->count() }}</span>
                </a>
              @empty
                <div class="px-3 py-2 text-xs text-gray-400 italic">
                  Belum ada komunitas yang dibuat.
                </div>
              @endforelse
            </nav>

            <div class="mt-4 pt-3 border-t border-gray-100 px-3">
              <a href="{{ route('communities.index') }}" class="flex items-center gap-2 text-xs font-medium text-brand-navy hover:text-blue-700">
                <span class="w-4 h-4 rounded-full bg-blue-100 flex items-center justify-center text-brand-navy font-bold">+</span>
                Jelajahi Komunitas Lain
              </a>
            </div>
          </div>

        </div>

        <!-- Student Mini Stats Widget -->
        <div class="bg-gradient-to-br from-blue-900 to-indigo-900 rounded-lg p-4 text-white shadow-sm">
          <div class="flex items-center gap-3 mb-2">
            <span class="text-xl">🏆</span>
            <div>
              <p class="text-xs text-blue-200">Poin Keaktifan</p>
              <p class="text-base font-bold text-amber-300">{{ number_format($userXp) }} XP (Level {{ $userLevel }})</p>
            </div>
          </div>
          <p class="text-[11px] text-blue-100 leading-tight">Buat 1 diskusi lagi hari ini untuk menyelesaikan misi harian!</p>
        </div>
      </aside>

      <!-- 3. Main Center Feed (Flexible width) -->
      <section class="flex-1 min-w-0 w-full space-y-4">

        <!-- Feed Filter / Sort Bar -->
        <div class="bg-white rounded-lg border border-gray-200 px-4 py-2.5 flex items-center justify-between shadow-sm">
          <div class="flex items-center gap-1 sm:gap-2">
            <!-- Terbaru -->
            <a href="{{ route('posts.index', array_merge(request()->query(), ['tab' => 'terbaru'])) }}" 
               class="px-3 py-1.5 text-xs font-semibold rounded-md transition {{ (!request('tab') || request('tab') === 'terbaru') ? 'bg-blue-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
              🔥 Terbaru
            </a>

            <!-- Terpopuler -->
            <a href="{{ route('posts.index', array_merge(request()->query(), ['tab' => 'populer'])) }}" 
               class="px-3 py-1.5 text-xs font-medium rounded-md transition {{ request('tab') === 'populer' ? 'bg-blue-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
              ⭐ Terpopuler
            </a>

            <!-- Mengikuti -->
            <a href="{{ route('posts.index', array_merge(request()->query(), ['tab' => 'mengikuti'])) }}" 
               class="px-3 py-1.5 text-xs font-medium rounded-md transition {{ request('tab') === 'mengikuti' ? 'bg-blue-900 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
              📌 Mengikuti
            </a>
          </div>

          <span class="text-xs text-gray-400 hidden sm:inline">
            @if(request('q'))
              Hasil pencarian: "{{ request('q') }}"
            @elseif(request('tab') === 'populer')
              Menampilkan diskusi terpopuler
            @elseif(request('tab') === 'mengikuti')
              Menampilkan kiriman dari komunitas yang kamu ikuti
            @elseif(request('tab') === 'diskusi_saya')
              Menampilkan kiriman milikmu
            @else
              Menampilkan diskusi aktif hari ini
            @endif
          </span>
        </div>

        <!-- Feed List -->
        @forelse($posts as $post)
          @php
            $authorInitial = strtoupper(substr($post->user->username ?? $post->user->name ?? 'A', 0, 2));
            $isLiked = $post->isLikedBy(auth()->user());
            
            // Check if content has title / multiple lines
            $hasMultipleLines = str_contains($post->content, "\n");
            $title = $hasMultipleLines ? \Illuminate\Support\Str::before($post->content, "\n") : null;
            $body = $hasMultipleLines ? trim(\Illuminate\Support\Str::after($post->content, "\n")) : $post->content;
          @endphp

          <article class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm hover:border-gray-300 transition">
            <!-- Card Header -->
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center gap-2.5">
                <!-- Avatar -->
                <div class="w-9 h-9 rounded-full bg-blue-100 text-brand-navy font-bold flex items-center justify-center text-xs border border-blue-200 uppercase">
                  {{ $authorInitial }}
                </div>
                <div class="flex flex-wrap items-center gap-1.5 text-sm">
                  <span class="font-bold text-gray-900 hover:text-brand-navy cursor-pointer">
                    {{ $post->user->username }}
                  </span>
                  <span class="text-gray-300">•</span>
                  <span class="text-gray-500 text-xs">{{ $post->created_at->diffForHumans() }}</span>
                  <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200 capitalize">
                    {{ $post->user->role === 'siswa' ? 'Siswa Aktif' : ucfirst($post->user->role) }}
                  </span>
                </div>
              </div>

              <!-- Right Badge: Community -->
              <a href="{{ route('communities.show', $post->community) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 cursor-pointer transition">
                <span>{{ $post->community->icon ?: '💬' }}</span>
                <span>{{ $post->community->name }}</span>
              </a>
            </div>

            <!-- Card Body -->
            <div class="mb-4">
              @if($title)
                <h2 onclick="window.location='{{ route('posts.show', $post) }}'" class="text-lg font-bold text-gray-900 mb-2 leading-snug hover:text-brand-navy cursor-pointer transition">
                  {{ $title }}
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $body }}</p>
              @else
                <p onclick="window.location='{{ route('posts.show', $post) }}'" class="text-base text-gray-800 leading-relaxed cursor-pointer hover:text-brand-navy transition whitespace-pre-line">
                  {{ $post->content }}
                </p>
              @endif
            </div>

            <!-- Card Footer (Action Bar) -->
            <div class="flex items-center justify-between pt-3 border-t border-gray-100 text-sm">
              <div class="flex items-center gap-5 text-gray-500">
                <!-- Like button -->
                <form action="{{ route('posts.like', $post) }}" method="POST" class="inline">
                  @csrf
                  <button type="submit" class="flex items-center gap-1.5 {{ $isLiked ? 'text-blue-900 font-bold' : 'hover:text-brand-navy text-gray-500' }} transition group font-medium text-xs sm:text-sm">
                    <span class="group-hover:scale-110 transition-transform">👍</span>
                    <span>{{ $post->likes_count }} Suka</span>
                  </button>
                </form>
                
                <!-- Comment button -->
                <a href="{{ route('posts.show', $post) }}" class="flex items-center gap-1.5 hover:text-brand-navy transition group font-medium text-xs sm:text-sm">
                  <span class="group-hover:scale-110 transition-transform">💬</span>
                  <span>{{ $post->comments_count }} Komentar</span>
                </a>

                <!-- Share button -->
                <button type="button" onclick="copyPostLink('{{ route('posts.show', $post) }}')" class="hidden sm:flex items-center gap-1.5 hover:text-brand-navy transition group font-medium text-xs sm:text-sm">
                  <span class="group-hover:scale-110 transition-transform">🔗</span>
                  <span>Bagikan</span>
                </button>

                <!-- Delete button (Author or Admin) -->
                @if(auth()->user()->id === $post->user_id || auth()->user()->isAdmin())
                  <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus diskusi ini?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs text-rose-500 hover:text-rose-700 transition font-medium">
                      Hapus
                    </button>
                  </form>
                @endif
              </div>

              <!-- Right-aligned Report Button -->
              <button type="button" onclick="openReportModal('{{ $post->id }}', '{{ addslashes(\Illuminate\Support\Str::limit($post->content, 40)) }}')" class="flex items-center gap-1 text-red-600 hover:text-red-700 hover:bg-red-50 px-2 py-1 rounded text-xs font-medium transition">
                <span>🚩</span>
                <span>Report</span>
              </button>
            </div>
          </article>
        @empty
          <!-- Empty State -->
          <div class="bg-white rounded-lg border border-gray-200 p-12 text-center shadow-sm">
            <div class="w-16 h-16 mx-auto mb-4 bg-blue-50 text-brand-navy rounded-full flex items-center justify-center text-2xl">
              📬
            </div>
            <h3 class="text-base font-bold text-gray-900 mb-1">Belum ada diskusi yang ditemukan</h3>
            <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">
              @if(request('tab') === 'mengikuti')
                Kamu belum mengikuti komunitas atau komunitas yang kamu ikuti belum memiliki postingan.
              @elseif(request('tab') === 'diskusi_saya')
                Kamu belum pernah membuat diskusi. Yuk mulai berbagi pertanyaan atau materi!
              @else
                Belum ada postingan diskusi aktif saat ini. Jadilah yang pertama memulai obrolan!
              @endif
            </p>
            <div class="flex items-center justify-center gap-3">
              <button onclick="openCreatePostModal()" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-4 py-2 rounded-md shadow-sm transition">
                + Buat Post Baru
              </button>
              <a href="{{ route('communities.index') }}" class="inline-flex items-center gap-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-sm px-4 py-2 rounded-md transition">
                Jelajahi Komunitas
              </a>
            </div>
          </div>
        @endforelse

        <!-- Pagination or Load More -->
        @if($posts->hasPages())
          <div class="py-4">
            {{ $posts->links() }}
          </div>
        @endif

      </section>

      <!-- 4. Right Sidebar (Rules & Tips - 250px wide) -->
      <aside class="w-full lg:w-[250px] flex-shrink-0 space-y-4">
        
        <!-- Rules Card -->
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
          <div class="flex items-center gap-2 mb-3 pb-2 border-b border-gray-100">
            <span class="text-lg">🛡️</span>
            <h3 class="font-bold text-gray-900 text-sm">Aturan Forum</h3>
          </div>
          
          <ul class="space-y-2.5 text-xs text-gray-600">
            <li class="flex items-start gap-2">
              <span class="text-blue-900 font-bold">•</span>
              <span>Gunakan bahasa yang sopan dan santun.</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-900 font-bold">•</span>
              <span>Dilarang konten SARA & ujaran kebencian.</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-900 font-bold">•</span>
              <span>Hargai privasi dan data warga sekolah.</span>
            </li>
            <li class="flex items-start gap-2">
              <span class="text-blue-900 font-bold">•</span>
              <span>Posting topik sesuai kategori komunitas yang relevan.</span>
            </li>
          </ul>

          <div class="mt-4 pt-3 border-t border-gray-100 text-center">
            <a href="#" onclick="alert('Pedoman Komunitas ForumSiswa:\n1. Saling menghargai sesama siswa & guru.\n2. Tidak menyebarkan hoax atau konten terlarang.\n3. Diskusi fokus pada pembelajaran dan minat positif.'); return false;" class="text-[11px] text-blue-800 hover:underline font-medium">
              Baca Pedoman Komunitas Lengkap →
            </a>
          </div>
        </div>

        <!-- Student Hotline / Admin Card -->
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
          <h4 class="font-bold text-gray-900 text-xs uppercase tracking-wide text-gray-400 mb-2">BANTUAN SISWA</h4>
          <p class="text-xs text-gray-600 mb-3">Mengalami kendala akun atau verifikasi NIS sekolah?</p>
          <a href="mailto:admin@forumsiswa.sch.id?subject=Bantuan%20Akun%20ForumSiswa" class="inline-flex items-center justify-center w-full px-3 py-1.5 text-xs font-semibold text-brand-navy bg-blue-50 hover:bg-blue-100 rounded-md transition border border-blue-200">
            Hubungi Admin Sekolah
          </a>
        </div>

        <!-- Footer Meta Links -->
        <div class="px-2 text-[11px] text-gray-400 space-y-1">
          <div class="flex flex-wrap gap-x-2 gap-y-1">
            <a href="{{ route('home') }}" class="hover:text-gray-600">Tentang</a>
            <span>•</span>
            <a href="#" class="hover:text-gray-600">Privasi</a>
            <span>•</span>
            <a href="#" class="hover:text-gray-600">Ketentuan</a>
            <span>•</span>
            <a href="mailto:admin@forumsiswa.sch.id" class="hover:text-gray-600">Bantuan</a>
          </div>
          <p class="pt-1">© 2026 ForumSiswa. Hak cipta dilindungi.</p>
        </div>

      </aside>

    </div>
  </main>

  <!-- ================= MODALS ================= -->

  <!-- Modal: + Buat Post -->
  <div id="create-post-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg border border-gray-200 overflow-hidden transform transition-all">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <span class="text-amber-500">✏️</span> Buat Diskusi Baru
        </h3>
        <button onclick="closeCreatePostModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
      </div>

      <form id="create-post-form" method="POST" action="" class="p-6 space-y-4">
        @csrf
        <!-- Select Komunitas -->
        <div>
          <label for="modal-community-select" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
            Pilih Komunitas <span class="text-rose-500">*</span>
          </label>
          <select id="modal-community-select" required onchange="updatePostFormAction(this.value)" class="w-full text-sm bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition">
            <option value="" disabled selected>-- Pilih Komunitas Tujuan --</option>
            @foreach($allCommunities as $comm)
              <option value="{{ $comm->id }}">
                {{ $comm->icon }} {{ $comm->name }} ({{ $comm->members_count ?? 0 }} anggota)
              </option>
            @endforeach
          </select>
          <p class="text-[11px] text-gray-400 mt-1">Pilih kategori yang paling sesuai dengan topik yang ingin kamu tanyakan.</p>
        </div>

        <!-- Textarea Content -->
        <div>
          <label for="post-content-textarea" class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
            Isi Diskusi / Pertanyaan <span class="text-rose-500">*</span>
          </label>
          <textarea id="post-content-textarea" 
                    name="content" 
                    rows="5" 
                    required 
                    maxlength="500"
                    placeholder="Tulis judul di baris pertama, lalu lanjutkan detail pertanyaan atau topik diskusimu di sini (maks. 500 karakter)..." 
                    class="w-full text-sm bg-gray-50 border border-gray-300 rounded-lg p-3 text-gray-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition resize-none"></textarea>
          <div class="flex justify-between items-center text-[11px] text-gray-400 mt-1">
            <span>Gunakan kalimat yang sopan dan santun</span>
            <span id="char-counter">0 / 500</span>
          </div>
        </div>

        <!-- Buttons -->
        <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
          <button type="button" onclick="closeCreatePostModal()" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition">
            Batal
          </button>
          <button type="submit" id="submit-post-btn" disabled class="px-5 py-2 text-sm font-bold bg-yellow-500 hover:bg-yellow-600 disabled:opacity-50 disabled:cursor-not-allowed text-brand-navy rounded-lg shadow-sm transition">
            Publikasikan Diskusi
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal: Laporkan Post (Report) -->
  <div id="report-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-md border border-gray-200 overflow-hidden transform transition-all">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-rose-50/50">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <span class="text-rose-600">🚩</span> Laporkan Diskusi
        </h3>
        <button onclick="closeReportModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
      </div>

      <form id="report-form" method="POST" action="" class="p-6 space-y-4">
        @csrf
        <p class="text-xs text-gray-600">
          Kamu akan melaporkan diskusi: <strong id="report-post-preview" class="text-gray-800 italic"></strong>
        </p>

        <div>
          <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
            Alasan Pelaporan <span class="text-rose-500">*</span>
          </label>
          <div class="space-y-2">
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-xs">
              <input type="radio" name="reason" value="spam" required class="text-brand-navy focus:ring-brand-navy">
              <span><strong>Spam / Iklan:</strong> Konten tidak relevan, promosi komersil, atau spamming.</span>
            </label>
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-xs">
              <input type="radio" name="reason" value="hate_speech" class="text-brand-navy focus:ring-brand-navy">
              <span><strong>Ujaran Kebencian / SARA:</strong> Menghina suku, agama, ras, atau antargolongan.</span>
            </label>
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-xs">
              <input type="radio" name="reason" value="inappropriate" class="text-brand-navy focus:ring-brand-navy">
              <span><strong>Konten Tidak Pantas:</strong> Pelecehan, kata kasar, atau perundungan.</span>
            </label>
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-xs">
              <input type="radio" name="reason" value="other" class="text-brand-navy focus:ring-brand-navy">
              <span><strong>Lainnya:</strong> Pelanggaran tata tertib sekolah lainnya.</span>
            </label>
          </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
          <button type="button" onclick="closeReportModal()" class="px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition">
            Batal
          </button>
          <button type="submit" class="px-5 py-2 text-sm font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg shadow-sm transition">
            Kirim Laporan
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Interactive JavaScript -->
  <script>
    // User profile dropdown toggle
    function toggleUserDropdown() {
      const menu = document.getElementById('user-dropdown-menu');
      menu.classList.toggle('hidden');
    }

    // Close dropdown on click outside
    document.addEventListener('click', function(e) {
      const btn = document.getElementById('user-menu-btn');
      const menu = document.getElementById('user-dropdown-menu');
      if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
      }
    });

    // Create post modal handlers
    function openCreatePostModal() {
      document.getElementById('create-post-modal').classList.remove('hidden');
    }

    function closeCreatePostModal() {
      document.getElementById('create-post-modal').classList.add('hidden');
    }

    function updatePostFormAction(communityId) {
      const form = document.getElementById('create-post-form');
      const submitBtn = document.getElementById('submit-post-btn');
      if (communityId) {
        form.action = `/communities/${communityId}/posts`;
        submitBtn.disabled = false;
      } else {
        form.action = '';
        submitBtn.disabled = true;
      }
    }

    // Character counter for post content
    const textarea = document.getElementById('post-content-textarea');
    const counter = document.getElementById('char-counter');
    if (textarea && counter) {
      textarea.addEventListener('input', function() {
        counter.textContent = `${this.value.length} / 500`;
      });
    }

    // Report modal handlers
    function openReportModal(postId, preview) {
      document.getElementById('report-post-preview').textContent = `"${preview}..."`;
      document.getElementById('report-form').action = `/posts/${postId}/report`;
      document.getElementById('report-modal').classList.remove('hidden');
    }

    function closeReportModal() {
      document.getElementById('report-modal').classList.add('hidden');
    }

    // Copy link helper
    function copyPostLink(url) {
      navigator.clipboard.writeText(url).then(() => {
        alert('Tautan diskusi berhasil disalin ke clipboard!');
      }).catch(() => {
        prompt('Salin tautan diskusi:', url);
      });
    }

    // Auto dismiss toasts after 4 seconds
    setTimeout(() => {
      const toastSuccess = document.getElementById('flash-toast');
      const toastErr = document.getElementById('flash-toast-err');
      if (toastSuccess) toastSuccess.remove();
      if (toastErr) toastErr.remove();
    }, 4000);
  </script>
</body>
</html>
