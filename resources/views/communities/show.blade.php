@extends('layouts.app')

@section('title', $community->name . ' - ForumSiswa')

@section('content')
  <!-- 3-Column Main Layout -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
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
        <x-xp-card :user="auth()->user()" />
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
                @can('report', $post)
                  <button type="button" onclick="openReportModal('{{ $post->id }}', '{{ addslashes(\Illuminate\Support\Str::limit($post->content, 40)) }}')" class="text-gray-400 hover:text-rose-600 transition p-1" title="Laporkan Post">
                    <span class="material-symbols-outlined text-base">flag</span>
                  </button>
                @endcan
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
  </div>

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

        <div class="mt-3 hidden" id="details-container">
            <label class="block text-sm font-medium text-gray-700">Detail Tambahan (Wajib jika pilih Lainnya)</label>
            <textarea name="details" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm text-sm"></textarea>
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
      <script>
          document.querySelectorAll('input[name="reason"]').forEach(radio => {
              radio.addEventListener('change', function() {
                  const container = document.getElementById('details-container');
                  if(this.value === 'other' || this.value === 'Lainnya') {
                      container.classList.remove('hidden');
                  } else {
                      container.classList.add('hidden');
                  }
              });
          });
      </script>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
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
  </script>
@endpush
