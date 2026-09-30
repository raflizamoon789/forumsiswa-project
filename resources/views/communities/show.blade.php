<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $community->name }} - ForumSiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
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
            },
            surface: '#f8f9ff',
            'surface-dim': '#cbdbf5',
            'surface-bright': '#f8f9ff',
            'surface-container-lowest': '#ffffff',
            'surface-container-low': '#eff4ff',
            'surface-container': '#e5eeff',
            'surface-container-high': '#dce9ff',
            'surface-container-highest': '#d3e4fe',
            'on-surface': '#0b1c30',
            'on-surface-variant': '#444651',
            'inverse-surface': '#213145',
            'inverse-on-surface': '#eaf1ff',
            outline: '#757682',
            'outline-variant': '#c5c5d3',
            'surface-tint': '#4059aa',
            primary: '#00236f',
            'on-primary': '#ffffff',
            'primary-container': '#1e3a8a',
            'on-primary-container': '#90a8ff',
            'inverse-primary': '#b6c4ff',
            secondary: '#855300',
            'on-secondary': '#ffffff',
            'secondary-container': '#fea619',
            'on-secondary-container': '#684000',
            tertiary: '#5d0004',
            'on-tertiary': '#ffffff',
            'tertiary-container': '#87000a',
            'on-tertiary-container': '#ff8b80',
            error: '#ba1a1a',
            'on-error': '#ffffff',
            'error-container': '#ffdad6',
            'on-error-container': '#93000a',
            'primary-fixed': '#dce1ff',
            'primary-fixed-dim': '#b6c4ff',
            'on-primary-fixed': '#00164e',
            'on-primary-fixed-variant': '#264191',
            'secondary-fixed': '#ffddb8',
            'secondary-fixed-dim': '#ffb95f',
            'on-secondary-fixed': '#2a1700',
            'on-secondary-fixed-variant': '#653e00',
          }
        }
      }
    }
  </script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

  <!-- Flash Toast Notifications -->
  @if(session('success'))
    <div id="flash-toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
      <span class="material-symbols-outlined text-xl">check_circle</span>
      <span class="text-sm font-medium">{{ session('success') }}</span>
      <button onclick="document.getElementById('flash-toast').remove()" class="text-emerald-200 hover:text-white text-base ml-2">&times;</button>
    </div>
  @endif

  @if(session('error') || $errors->any())
    <div id="flash-toast-err" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
      <span class="material-symbols-outlined text-xl">error</span>
      <span class="text-sm font-medium">{{ session('error') ?? $errors->first() }}</span>
      <button onclick="document.getElementById('flash-toast-err').remove()" class="text-rose-200 hover:text-white text-base ml-2">&times;</button>
    </div>
  @endif

  <!-- 1. Top Navbar (Sticky) -->
  <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      
      <!-- Left: Logo & Search Bar -->
      <div class="flex items-center gap-8">
        <a class="flex items-center gap-2.5 group" href="{{ route('posts.index') }}">
          <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white shadow-sm group-hover:bg-brand-navyDark transition">
            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zM3.45 8.15L12 12.04l8.55-3.89L12 4.15 3.45 8.15zM5 11.23v4.61c0 2.84 3.13 5.16 7 5.16s7-2.32 7-5.16v-4.61l-7 3.18-7-3.18z"></path>
            </svg>
          </div>
          <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
        </a>

        <!-- Search Input (Desktop) -->
        <form action="{{ route('posts.index') }}" method="GET" class="hidden md:flex items-center relative w-72 lg:w-96">
          <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
          </span>
          <input class="w-full pl-9 pr-4 py-1.5 text-sm bg-gray-50 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-navy focus:bg-white transition text-gray-700 placeholder-gray-400" 
                 name="q" 
                 placeholder="Cari diskusi, topik, materi..." 
                 type="text"/>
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
            <!-- Avatar with Initial -->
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
              <span class="material-symbols-outlined text-gray-400 text-lg">forum</span>
              <span>Diskusi Saya</span>
            </a>

            @if(auth()->user()->isAdmin())
              <a href="{{ route('communities.create') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                <span class="material-symbols-outlined text-gray-400 text-lg">add_circle</span>
                <span>Tambah Komunitas</span>
              </a>
              <a href="{{ route('communities.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                <span class="material-symbols-outlined text-gray-400 text-lg">settings</span>
                <span>Kelola Data Master Komunitas</span>
              </a>
            @endif

            <div class="border-t border-gray-100 my-1"></div>

            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 transition text-left">
                <span class="material-symbols-outlined text-rose-500 text-lg">logout</span>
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
    <div class="flex flex-col lg:flex-row gap-6 w-full items-start">
      
      <!-- LEFT SIDEBAR (250px w-64 shrink-0) -->
      <aside class="w-full lg:w-64 shrink-0 flex flex-col gap-5">
        <!-- Nav Menu Card -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 flex flex-col gap-1">
          <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 transition text-sm font-medium" href="{{ route('posts.index') }}">
            <span class="material-symbols-outlined text-brand-navy text-lg">home</span>
            <span>Beranda</span>
          </a>
          <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 transition text-sm font-medium" href="{{ route('posts.index', ['tab' => 'populer']) }}">
            <span class="material-symbols-outlined text-gray-400 text-lg">local_fire_department</span>
            <span>Populer</span>
          </a>
          <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-50 transition text-sm font-medium" href="{{ route('posts.index', ['tab' => 'diskusi_saya']) }}">
            <span class="material-symbols-outlined text-gray-400 text-lg">forum</span>
            <span>Diskusi Saya</span>
          </a>
        </div>

        <!-- Komunitas Saya Widget -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 flex flex-col gap-3">
          <div class="flex items-center justify-between px-1">
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Komunitas Saya</span>
            <span class="text-xs bg-blue-50 text-brand-navy px-2 py-0.5 rounded-full font-semibold">{{ $myCommunities->count() }}</span>
          </div>

          <nav class="flex flex-col gap-1">
            @php
              $displayComms = $myCommunities->isNotEmpty() ? $myCommunities : $allCommunities->take(5);
            @endphp

            @foreach($displayComms as $c)
              @php $isActive = $c->id === $community->id; @endphp
              <a class="flex items-center justify-between px-3 py-2 rounded-lg {{ $isActive ? 'bg-blue-50 text-brand-navy font-bold' : 'text-gray-600 hover:bg-gray-50 font-medium' }} text-sm transition" 
                 href="{{ route('communities.show', $c) }}">
                <div class="flex items-center gap-2.5 min-w-0">
                  <span class="text-base">{{ $c->icon ?: '💬' }}</span>
                  <span class="truncate">{{ $c->name }}</span>
                </div>
                <span class="text-xs {{ $isActive ? 'bg-brand-navy text-white' : 'text-gray-400' }} px-2 py-0.5 rounded-full shrink-0">
                  {{ $c->members_count ?? $c->members()->count() }}
                </span>
              </a>
            @endforeach
          </nav>

          <a href="{{ route('communities.index') }}" class="w-full mt-2 py-2 px-3 rounded-lg bg-gray-50 hover:bg-gray-100 text-brand-navy text-xs font-semibold transition flex items-center justify-center gap-1.5 border border-gray-200">
            <span class="material-symbols-outlined text-base">explore</span>
            <span>+ Jelajahi Komunitas</span>
          </a>
        </div>

        <!-- Poin Keaktifan Student XP Card -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-4 flex flex-col gap-3">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-amber-500" style="font-variation-settings: 'FILL' 1;">military_tech</span>
              <span class="font-bold text-sm text-gray-900">Poin Keaktifan</span>
            </div>
            <span class="text-xs bg-amber-100 text-amber-800 px-2 py-0.5 rounded font-bold">Lvl {{ $userLevel }}</span>
          </div>
          <div>
            <div class="flex justify-between items-baseline mb-1">
              <span class="text-lg font-bold text-brand-navy">{{ number_format($userXp) }} <span class="text-xs text-gray-400 font-normal">XP</span></span>
              <span class="text-xs text-gray-400">Target: {{ ($userLevel) * 300 }} XP</span>
            </div>
            <!-- XP Progress bar -->
            <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
              <div class="bg-amber-400 h-full rounded-full transition-all duration-500" style="width: {{ min(100, ($userXp % 300) / 3) }}%;"></div>
            </div>
          </div>
          <p class="text-xs text-gray-500">
            Terus aktif berdiskusi untuk membuka lencana <span class="font-bold text-brand-navy">Master Diskusi Siswa</span>.
          </p>
        </div>
      </aside>

      <!-- CENTER MAIN CONTENT (flex-1 min-w-0) -->
      <div class="flex-1 min-w-0 flex flex-col gap-5">
        
        <!-- Breadcrumbs -->
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-gray-500">
          <a class="hover:text-brand-navy transition" href="{{ route('posts.index') }}">Beranda</a>
          <span class="text-xs">›</span>
          <a class="hover:text-brand-navy transition" href="{{ route('communities.index') }}">Komunitas</a>
          <span class="text-xs">›</span>
          <span class="text-brand-navy font-bold">{{ $community->name }}</span>
        </nav>

        <!-- Top Community Banner Card -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
          <div class="absolute -right-12 -top-12 w-48 h-48 bg-blue-50 rounded-full opacity-60 pointer-events-none"></div>
          
          <div class="flex items-start gap-4 z-10">
            <div class="w-16 h-16 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-4xl shrink-0 shadow-inner">
              {{ $community->icon ?: '💬' }}
            </div>
            <div class="flex flex-col gap-2">
              <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-bold text-brand-navy">{{ $community->name }}</h1>
                <span class="bg-blue-100 text-brand-navy text-xs font-semibold px-2.5 py-0.5 rounded-full">Publik</span>
                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Akademik &amp; Vokasi</span>
              </div>
              <p class="text-sm text-gray-600 max-w-2xl leading-relaxed">
                {{ $community->description }}
              </p>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row md:flex-col items-start md:items-end justify-between gap-3 shrink-0 z-10">
            <!-- Member Counter Stats -->
            <div class="flex items-center gap-3 text-gray-600 text-xs font-medium">
              <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-md">
                <span class="material-symbols-outlined text-base text-brand-navy">group</span>
                <span class="font-bold text-gray-800">{{ $community->members_count ?? $community->members()->count() }}</span> Anggota
              </div>
              <div class="flex items-center gap-1.5 bg-gray-50 border border-gray-200 px-3 py-1.5 rounded-md">
                <span class="material-symbols-outlined text-base text-amber-500">forum</span>
                <span class="font-bold text-gray-800">{{ $community->posts_count ?? $community->posts()->count() }}</span> Diskusi
              </div>
            </div>

            <!-- Join / Leave Status Button -->
            <div class="flex items-center gap-2">
              <form action="{{ route('communities.join', $community) }}" method="POST">
                @csrf
                @if($isJoined)
                  <button type="submit" 
                          title="Klik untuk keluar dari komunitas"
                          class="inline-flex items-center gap-2 bg-blue-50 hover:bg-rose-50 text-brand-navy hover:text-rose-700 font-semibold text-xs px-4 py-2 rounded-lg border border-blue-200 hover:border-rose-200 transition active:scale-[0.98]">
                    <span class="material-symbols-outlined text-base text-brand-navy" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                    <span>Sudah Bergabung</span>
                  </button>
                @else
                  <button type="submit" 
                          class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-bold text-xs px-4 py-2 rounded-lg shadow-sm transition active:scale-[0.98]">
                    <span class="material-symbols-outlined text-base">add</span>
                    <span>+ Gabung Komunitas</span>
                  </button>
                @endif
              </form>

              @if(auth()->user()->isAdmin())
                <a href="{{ route('communities.edit', $community) }}" class="inline-flex items-center gap-1 text-xs text-gray-500 hover:text-brand-navy bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition" title="Edit Komunitas (Admin)">
                  <span class="material-symbols-outlined text-sm">edit</span>
                  <span>Edit</span>
                </a>
              @endif
            </div>
          </div>
        </div>

        <!-- Filter Bar & Search Subnav -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <!-- Tabs -->
          <div class="flex items-center gap-1 overflow-x-auto">
            <a href="{{ route('communities.show', [$community, 'tab' => 'terbaru']) }}" 
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md {{ (!request('tab') || request('tab') === 'terbaru') ? 'bg-brand-navy text-white shadow-sm' : 'hover:bg-gray-100 text-gray-600' }} text-xs font-semibold shrink-0 transition">
              <span>🔥</span>
              <span>Postingan Terbaru</span>
            </a>
            <a href="{{ route('communities.show', [$community, 'tab' => 'populer']) }}" 
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md {{ request('tab') === 'populer' ? 'bg-brand-navy text-white shadow-sm' : 'hover:bg-gray-100 text-gray-600' }} text-xs font-medium shrink-0 transition">
              <span>⭐</span>
              <span>Diskusi Terpopuler</span>
            </a>
            <a href="{{ route('communities.show', [$community, 'tab' => 'belum_terjawab']) }}" 
               class="inline-flex items-center gap-1.5 px-3 py-2 rounded-md {{ request('tab') === 'belum_terjawab' ? 'bg-brand-navy text-white shadow-sm' : 'hover:bg-gray-100 text-gray-600' }} text-xs font-medium shrink-0 transition">
              <span>💬</span>
              <span>Belum Terjawab</span>
            </a>
          </div>

          <!-- Post Count Status -->
          <div class="text-xs text-gray-400 px-2 sm:px-0">
            Menampilkan diskusi komunitas <strong>{{ $community->name }}</strong>
          </div>
        </div>

        <!-- Feed Stack: Post Cards -->
        <div class="flex flex-col gap-4">
          @forelse($posts as $post)
            @php
              $authorInitial = strtoupper(substr($post->user->username ?? $post->user->name ?? 'A', 0, 2));
              $isLiked = $post->isLikedBy(auth()->user());
              
              // Title and body extraction
              $hasMultipleLines = str_contains($post->content, "\n");
              $postTitle = $hasMultipleLines ? \Illuminate\Support\Str::before($post->content, "\n") : null;
              $postContent = $hasMultipleLines ? trim(\Illuminate\Support\Str::after($post->content, "\n")) : $post->content;
            @endphp

            <article class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 hover:shadow-md transition flex flex-col gap-3.5">
              <!-- Author Header -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-brand-navy text-white font-bold text-sm flex items-center justify-center shrink-0 uppercase">
                    {{ $authorInitial }}
                  </div>
                  <div>
                    <div class="flex items-center gap-2 flex-wrap">
                      <span class="font-bold text-gray-900 hover:text-brand-navy cursor-pointer text-sm">
                        {{ $post->user->username }}
                      </span>
                      @if(auth()->id() === $post->user_id)
                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">Kamu</span>
                      @else
                        <span class="bg-blue-50 text-brand-navy text-[10px] font-medium px-2 py-0.5 rounded-full border border-blue-200 capitalize">
                          {{ $post->user->role === 'siswa' ? 'Siswa Aktif' : ucfirst($post->user->role) }}
                        </span>
                      @endif
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mt-0.5">
                      <span>{{ $post->created_at->diffForHumans() }}</span>
                      <span>•</span>
                      <span class="text-brand-navy font-medium">{{ $community->icon }} {{ $community->name }}</span>
                    </div>
                  </div>
                </div>

                <!-- Delete or Bookmark -->
                @if(auth()->user()->id === $post->user_id || auth()->user()->isAdmin())
                  <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus diskusi ini?')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-rose-500 hover:text-rose-700 text-xs font-semibold p-1 transition" title="Hapus Diskusi">
                      Hapus
                    </button>
                  </form>
                @endif
              </div>

              <!-- Title & Content -->
              <div class="flex flex-col gap-2">
                @if($postTitle)
                  <h2 onclick="window.location='{{ route('posts.show', $post) }}'" class="text-base font-bold text-gray-900 hover:text-brand-navy cursor-pointer transition leading-snug">
                    {{ $postTitle }}
                  </h2>
                  <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">
                    {{ $postContent }}
                  </p>
                @else
                  <p onclick="window.location='{{ route('posts.show', $post) }}'" class="text-sm text-gray-800 leading-relaxed cursor-pointer hover:text-brand-navy transition whitespace-pre-line">
                    {{ $post->content }}
                  </p>
                @endif
              </div>

              <!-- Action Footer -->
              <div class="flex items-center justify-between pt-3 mt-1 bg-gray-50/80 -mx-5 -mb-5 px-5 py-3 rounded-b-lg border-t border-gray-100 text-xs">
                <div class="flex items-center gap-4">
                  <!-- Upvote / Like -->
                  <form action="{{ route('posts.like', $post) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-1.5 {{ $isLiked ? 'text-brand-navy font-bold' : 'text-gray-500 hover:text-brand-navy' }} transition group font-medium">
                      <span class="material-symbols-outlined text-base group-hover:scale-110 transition">thumb_up</span>
                      <span>{{ $post->likes_count }} Suka</span>
                    </button>
                  </form>

                  <!-- Comments -->
                  <a href="{{ route('posts.show', $post) }}" class="flex items-center gap-1.5 text-gray-500 hover:text-brand-navy font-medium transition group">
                    <span class="material-symbols-outlined text-base group-hover:scale-110 transition">chat_bubble</span>
                    <span>{{ $post->comments_count }} Komentar</span>
                  </a>

                  <!-- Share -->
                  <button type="button" onclick="copyPostLink('{{ route('posts.show', $post) }}')" class="flex items-center gap-1.5 text-gray-500 hover:text-brand-navy font-medium transition">
                    <span class="material-symbols-outlined text-base">share</span>
                    <span>Bagikan</span>
                  </button>
                </div>

                <!-- Report button -->
                <button type="button" onclick="openReportModal('{{ $post->id }}', '{{ addslashes(\Illuminate\Support\Str::limit($post->content, 40)) }}')" class="text-gray-400 hover:text-rose-600 transition p-1" title="Laporkan Post">
                  <span class="material-symbols-outlined text-base">flag</span>
                </button>
              </div>
            </article>
          @empty
            <div class="bg-white rounded-lg border border-gray-200 p-12 text-center shadow-sm">
              <div class="w-16 h-16 mx-auto mb-4 bg-blue-50 text-brand-navy rounded-full flex items-center justify-center text-3xl">
                {{ $community->icon ?: '💬' }}
              </div>
              <h3 class="text-base font-bold text-gray-900 mb-1">Belum ada diskusi di komunitas ini</h3>
              <p class="text-sm text-gray-500 max-w-md mx-auto mb-6">
                Jadilah siswa pertama yang membuka obrolan, bertanya soal materi, atau berbagi info di komunitas <strong>{{ $community->name }}</strong>!
              </p>
              <button onclick="openCreatePostModal()" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-5 py-2.5 rounded-lg shadow-sm transition">
                + Buat Diskusi Pertama
              </button>
            </div>
          @endforelse
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
          <div class="py-4">
            {{ $posts->links() }}
          </div>
        @endif

      </div>

      <!-- RIGHT SIDEBAR (260px shrink-0) -->
      <aside class="w-full lg:w-72 shrink-0 flex flex-col gap-5">
        
        <!-- Aturan Komunitas Card -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex flex-col gap-4">
          <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <span class="text-xl">🛡️</span>
            <h3 class="font-bold text-sm text-brand-navy">Aturan Komunitas</h3>
          </div>
          <ul class="flex flex-col gap-3 text-xs text-gray-600">
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1.5"></span>
              <span>Gunakan bahasa yang sopan dan santun antar sesama siswa.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1.5"></span>
              <span>Cantumkan sumber/kredit jika membagikan tutorial atau kode pemrograman.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1.5"></span>
              <span>Dilarang menyebarkan file berbahaya, malware, atau script cheat.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1.5"></span>
              <span>Hargai privasi dan dilarang membagikan kredensial akun portal sekolah.</span>
            </li>
            <li class="flex items-start gap-2.5">
              <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0 mt-1.5"></span>
              <span>Posting topik yang relevan seputar {{ $community->name }}.</span>
            </li>
          </ul>
          <div class="pt-1">
            <a class="inline-flex items-center gap-1 text-brand-navy hover:underline text-xs font-semibold transition" href="#" onclick="alert('Pedoman Resmi Komunitas ForumSiswa:\n1. Mengutamakan etika belajar & saling tolong-menolong.\n2. Bebas dari konten SARA, bullying, dan pelecehan.\n3. Laporkan konten yang melanggar kepada moderator.'); return false;">
              <span>Baca Pedoman Komunitas Lengkap</span>
              <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
          </div>
        </div>

        <!-- Moderator Komunitas Widget -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex flex-col gap-4">
          <div class="flex items-center gap-2 pb-2 border-b border-gray-100">
            <span class="material-symbols-outlined text-brand-navy text-xl">admin_panel_settings</span>
            <h3 class="font-bold text-sm text-brand-navy">Moderator Komunitas</h3>
          </div>
          <div class="flex flex-col gap-3">
            <!-- Guru Pembina -->
            <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50 border border-gray-100">
              <div class="w-9 h-9 rounded-full bg-brand-navy text-white flex items-center justify-center font-bold text-xs shrink-0">
                BS
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs text-gray-900 truncate font-semibold">Pak Budi Santoso, S.Kom</div>
                <div class="text-[11px] text-gray-400 truncate">Guru Produktif (Pembina)</div>
              </div>
            </div>

            <!-- Koordinator Siswa -->
            <div class="flex items-center gap-3 p-2 rounded-lg bg-gray-50 border border-gray-100">
              <div class="w-9 h-9 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-xs shrink-0">
                JK
              </div>
              <div class="min-w-0 flex-1">
                <div class="text-xs text-gray-900 truncate font-semibold">Joni_Koding</div>
                <div class="text-[11px] text-gray-400 truncate">Koordinator Siswa (Kelas XII)</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bantuan Siswa Card -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-5 flex flex-col gap-3">
          <div class="flex items-center gap-2 text-amber-600">
            <span class="material-symbols-outlined text-lg">help_center</span>
            <h3 class="font-bold text-sm text-gray-900">Bantuan Siswa</h3>
          </div>
          <p class="text-xs text-gray-600 leading-relaxed">
            Mengalami kendala akun, validasi lencana keaktifan, atau verifikasi NIS sekolah?
          </p>
          <a href="mailto:admin@forumsiswa.sch.id?subject=Bantuan%20Komunitas%20{{ urlencode($community->name) }}" class="w-full mt-1 bg-blue-50 hover:bg-blue-100 text-brand-navy font-semibold text-xs py-2.5 px-4 rounded-lg transition active:scale-[0.98] flex items-center justify-center gap-2 border border-blue-200">
            <span class="material-symbols-outlined text-base">support_agent</span>
            <span>Hubungi Admin Sekolah</span>
          </a>
        </div>

      </aside>

    </div>
  </main>

  <!-- ================= MODALS ================= -->

  <!-- Modal: + Buat Post (Pre-selected with this community) -->
  <div id="create-post-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-lg border border-gray-200 overflow-hidden transform transition-all">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
          <span class="text-amber-500">✏️</span> Buat Diskusi di {{ $community->name }}
        </h3>
        <button onclick="closeCreatePostModal()" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
      </div>

      <form id="create-post-form" method="POST" action="{{ route('posts.store', $community) }}" class="p-6 space-y-4">
        @csrf
        <!-- Select Komunitas -->
        <div>
          <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
            Komunitas Tujuan
          </label>
          <div class="flex items-center gap-2 p-2.5 bg-blue-50 rounded-lg border border-blue-200 text-sm font-semibold text-brand-navy">
            <span>{{ $community->icon }}</span>
            <span>{{ $community->name }}</span>
            <span class="text-xs text-gray-500 font-normal ml-auto">(Komunitas Terpilih)</span>
          </div>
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
                    placeholder="Tulis judul di baris pertama, lalu lanjutkan penjelasan atau topik diskusimu di sini (maks. 500 karakter)..." 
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
          <button type="submit" class="px-5 py-2 text-sm font-bold bg-yellow-500 hover:bg-yellow-600 text-brand-navy rounded-lg shadow-sm transition">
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
              <span><strong>Spam / Iklan:</strong> Konten tidak relevan atau promosi komersil.</span>
            </label>
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-gray-200 hover:bg-gray-50 cursor-pointer text-xs">
              <input type="radio" name="reason" value="hate_speech" class="text-brand-navy focus:ring-brand-navy">
              <span><strong>Ujaran Kebencian / SARA:</strong> Menghina suku, agama, ras.</span>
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
    function toggleUserDropdown() {
      const menu = document.getElementById('user-dropdown-menu');
      menu.classList.toggle('hidden');
    }

    document.addEventListener('click', function(e) {
      const btn = document.getElementById('user-menu-btn');
      const menu = document.getElementById('user-dropdown-menu');
      if (btn && menu && !btn.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.add('hidden');
      }
    });

    function openCreatePostModal() {
      document.getElementById('create-post-modal').classList.remove('hidden');
    }

    function closeCreatePostModal() {
      document.getElementById('create-post-modal').classList.add('hidden');
    }

    const textarea = document.getElementById('post-content-textarea');
    const counter = document.getElementById('char-counter');
    if (textarea && counter) {
      textarea.addEventListener('input', function() {
        counter.textContent = `${this.value.length} / 500`;
      });
    }

    function openReportModal(postId, preview) {
      document.getElementById('report-post-preview').textContent = `"${preview}..."`;
      document.getElementById('report-form').action = `/posts/${postId}/report`;
      document.getElementById('report-modal').classList.remove('hidden');
    }

    function closeReportModal() {
      document.getElementById('report-modal').classList.add('hidden');
    }

    function copyPostLink(url) {
      navigator.clipboard.writeText(url).then(() => {
        alert('Tautan diskusi berhasil disalin ke clipboard!');
      }).catch(() => {
        prompt('Salin tautan diskusi:', url);
      });
    }

    setTimeout(() => {
      const toastSuccess = document.getElementById('flash-toast');
      const toastErr = document.getElementById('flash-toast-err');
      if (toastSuccess) toastSuccess.remove();
      if (toastErr) toastErr.remove();
    }, 4000);
  </script>
</body>
</html>
