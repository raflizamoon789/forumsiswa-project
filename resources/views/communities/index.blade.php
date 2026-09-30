<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Jelajahi Komunitas - ForumSiswa</title>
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
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

  <!-- Flash Toast Notifications -->
  @if(session('success'))
    <div id="flash-toast" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg">
      <span class="material-symbols-outlined text-xl">check_circle</span>
      <span class="text-sm font-medium">{{ session('success') }}</span>
      <button onclick="document.getElementById('flash-toast').remove()" class="text-emerald-200 hover:text-white text-base ml-2">&times;</button>
    </div>
  @endif

  <!-- Top Navbar -->
  <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <div class="flex items-center gap-8">
        <a class="flex items-center gap-2.5 group" href="{{ route('posts.index') }}">
          <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white shadow-sm group-hover:bg-brand-navyDark transition">
            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zM3.45 8.15L12 12.04l8.55-3.89L12 4.15 3.45 8.15zM5 11.23v4.61c0 2.84 3.13 5.16 7 5.16s7-2.32 7-5.16v-4.61l-7 3.18-7-3.18z"></path>
            </svg>
          </div>
          <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
        </a>
      </div>

      <div class="flex items-center gap-4">
        @if(auth()->user()->isAdmin())
          <a href="{{ route('communities.create') }}" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy font-semibold text-sm px-4 py-2 rounded-md shadow-sm transition active:scale-[0.98]">
            <span class="material-symbols-outlined text-lg">add</span>
            <span>+ Tambah Komunitas (Admin)</span>
          </a>
        @endif

        <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-brand-navy hover:underline">
          Kembali ke Dashboard →
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content Container -->
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full flex-1">
    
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

    <!-- Community Grid Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach($communities as $comm)
        @php
          $isMember = auth()->user()->communities()->where('communities.id', $comm->id)->exists();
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

  </main>
</body>
</html>
