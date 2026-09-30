<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ForumSiswa - Wadah Diskusi & Komunitas Pelajar</title>
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            brand: {
              navy: '#1e3a8a', // Deep Navy Blue (bg-blue-900)
              navyDark: '#172554',
              navyLight: '#1e40af',
              yellow: '#f59e0b', // Vibrant Amber/Yellow (bg-yellow-500)
              yellowHover: '#d97706',
            }
          }
        }
      }
    }
  </script>
  @if (file_exists(public_path('build/manifest.json')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen flex flex-col selection:bg-yellow-200 selection:text-blue-900">

  <!-- 1. STICKY TOP NAVBAR -->
  <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-gray-200 transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
      <!-- Left: Logo -->
      <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
        <div class="w-9 h-9 rounded-lg bg-blue-900 flex items-center justify-center text-yellow-500 shadow-sm group-hover:scale-105 transition-transform">
          <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
            <path d="M12 3L1 9L12 15L21 10.09V17H23V9M5 13.18V17.18L12 21L19 17.18V13.18L12 17L5 13.18Z"/>
          </svg>
        </div>
        <span class="text-xl font-bold tracking-tight text-blue-900">ForumSiswa</span>
      </a>

      <!-- Right Navigation & Action -->
      <div class="flex items-center gap-4 sm:gap-8">
        <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-600">
          <a href="#komunitas" class="hover:text-blue-900 transition-colors">Komunitas</a>
          <a href="#tentang-panduan" class="hover:text-blue-900 transition-colors">Tentang &amp; Panduan</a>
        </nav>
        
        <div class="flex items-center gap-3">
          @auth
            <a href="{{ Route::has('posts.index') ? route('posts.index') : url('/posts') }}" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md bg-yellow-500 hover:bg-yellow-600 text-blue-900 shadow-sm transition-all duration-150 active:scale-95">
              Buka Feed
            </a>
          @else
            <a href="#modal-login" onclick="openLoginModal()" class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-md bg-yellow-500 hover:bg-yellow-600 text-blue-900 shadow-sm transition-all duration-150 active:scale-95">
              Masuk
            </a>
          @endauth
        </div>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT CONTAINER -->
  <main class="flex-grow">

    <!-- 2. HERO SECTION (Beranda Guest) -->
    <section class="bg-blue-900 text-white relative overflow-hidden py-14 md:py-20">
      <!-- Decorative Background Elements -->
      <div class="absolute -right-24 -top-24 w-96 h-96 bg-blue-800/40 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-blue-950/60 rounded-full blur-2xl pointer-events-none"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
          
          <!-- Left Column: Copy & CTAs (7 cols on desktop) -->
          <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-800/70 border border-blue-700/60 text-xs font-semibold text-yellow-400">
              <span>💡</span> Wadah Kreativitas &amp; Diskusi Siswa
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
              Ruang diskusi terbuka berbasis minat untuk warga sekolah.
            </h1>

            <p class="text-base sm:text-lg text-blue-100 max-w-2xl mx-auto lg:mx-0 leading-relaxed font-normal">
              Bergabung dengan komunitas yang sesuai minatmu dan mulai berdiskusi bersama teman-teman sekolah. Bebas berbagi ide secara sehat, positif, dan interaktif!
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 sm:gap-4 pt-2">
              <a href="#komunitas" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-semibold shadow-md transition-all active:scale-95">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                  <path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
                </svg>
                Lihat Komunitas
              </a>
              @auth
                <a href="{{ Route::has('posts.index') ? route('posts.index') : url('/posts') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-md border-2 border-white text-white font-semibold hover:bg-white hover:text-blue-900 transition-colors">
                  Buka Feed
                </a>
              @else
                <button onclick="openLoginModal()" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3 rounded-md border-2 border-white text-white font-semibold hover:bg-white hover:text-blue-900 transition-colors">
                  Masuk
                </button>
              @endauth
            </div>

            <!-- Quick Trust Info -->
            <div class="pt-4 flex items-center justify-center lg:justify-start gap-6 text-xs text-blue-200">
              <div class="flex items-center gap-1.5">
                <span class="text-yellow-400">✓</span> Khusus Warga Sekolah
              </div>
              <div class="flex items-center gap-1.5">
                <span class="text-yellow-400">✓</span> Login Akun NIS Resmi
              </div>
              <div class="flex items-center gap-1.5">
                <span class="text-yellow-400">✓</span> Diskusi Terpantau
              </div>
            </div>
          </div>

          <!-- Right Column: Visual Graphic Area (5 cols on desktop) -->
          <div class="lg:col-span-5 flex justify-center">
            <div class="w-full max-w-md bg-blue-800/80 border border-blue-700/70 rounded-2xl p-6 sm:p-8 shadow-2xl relative backdrop-blur-sm">
              <!-- Decorative Mockup Card Header -->
              <div class="flex items-center justify-between pb-4 border-b border-blue-700/60 mb-5">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 rounded-full bg-red-400/80"></div>
                  <div class="w-3 h-3 rounded-full bg-yellow-400/80"></div>
                  <div class="w-3 h-3 rounded-full bg-green-400/80"></div>
                </div>
                <span class="text-xs font-medium text-blue-200 tracking-wide">komunitas.forumsiswa.sch.id</span>
              </div>

              <!-- Graphic Vector / Mock Illustration Inside -->
              <div class="space-y-4">
                <div class="bg-blue-900/90 rounded-xl p-4 border border-blue-700/50 flex items-start gap-3.5">
                  <div class="text-2xl p-2 bg-blue-800 rounded-lg">💻</div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                      <span class="text-xs font-semibold text-yellow-400">Teknologi &amp; Coding</span>
                      <span class="text-[10px] text-blue-300">Baru saja</span>
                    </div>
                    <p class="text-xs text-white font-medium truncate">Ada yang mau bikin project IoT buat mading digital?</p>
                    <div class="mt-2 flex items-center gap-3 text-[11px] text-blue-300">
                      <span>💬 14 tanggapan</span>
                      <span>👍 28 suka</span>
                    </div>
                  </div>
                </div>

                <div class="bg-blue-900/90 rounded-xl p-4 border border-blue-700/50 flex items-start gap-3.5 opacity-90">
                  <div class="text-2xl p-2 bg-blue-800 rounded-lg">📢</div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                      <span class="text-xs font-semibold text-yellow-400">Info Sekolah</span>
                      <span class="text-[10px] text-blue-300">1 jam lalu</span>
                    </div>
                    <p class="text-xs text-white font-medium truncate">Pendaftaran Lomba Karya Ilmiah Remaja 2026 dibuka!</p>
                    <div class="mt-2 flex items-center gap-3 text-[11px] text-blue-300">
                      <span>💬 32 tanggapan</span>
                      <span>👍 64 suka</span>
                    </div>
                  </div>
                </div>

                <div class="bg-blue-900/90 rounded-xl p-4 border border-blue-700/50 flex items-start gap-3.5 opacity-75">
                  <div class="text-2xl p-2 bg-blue-800 rounded-lg">🎮</div>
                  <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                      <span class="text-xs font-semibold text-yellow-400">Gaming &amp; Esports</span>
                      <span class="text-[10px] text-blue-300">3 jam lalu</span>
                    </div>
                    <p class="text-xs text-white font-medium truncate">Open Recruitment tim turnamen antar-sekolah</p>
                  </div>
                </div>
              </div>

              <!-- Banner prompt badge -->
              <div class="mt-5 p-3 rounded-lg bg-yellow-500/15 border border-yellow-400/30 text-center">
                <p class="text-xs font-medium text-yellow-300">
                  🔒 Masuk untuk membuka dan menulis utasan baru
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- 3. DAFTAR KOMUNITAS PUBLIK SECTION -->
    <section id="komunitas" class="py-16 md:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-blue-900 tracking-tight">
          Pilih Komunitasmu
        </h2>
        <p class="mt-3 text-sm sm:text-base text-gray-500">
          Temukan komunitas yang sesuai dengan minat dan passionmu. Terhubung dengan teman satu sekolah yang sefrekuensi!
        </p>
      </div>

      <!-- 7 Community Cards Grid (3 columns on desktop, 1 on mobile) -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Card 1: Film & Series -->
        <div onclick="promptLogin('Film & Series')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Film & Series">🎬</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 142 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Film &amp; Series
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Diskusi film favorit, review bioskop, dan bedah plot twist seru.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 2: Kuliner -->
        <div onclick="promptLogin('Kuliner')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Kuliner">🍜</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 98 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Kuliner
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Rekomendasi jajan kantin, spot kuliner hits sekitar sekolah, dan resep mudah.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 3: Musik -->
        <div onclick="promptLogin('Musik')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Musik">🎸</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 185 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Musik
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Bagi playlist Spotify, info latihan band sekolah, dan diskusi instrumen musik.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 4: Gaming -->
        <div onclick="promptLogin('Gaming')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Gaming">🎮</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 256 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Gaming
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Tips & trik game, mabar santai bareng teman, dan info turnamen esports.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 5: Teknologi -->
        <div onclick="promptLogin('Teknologi')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Teknologi">💻</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 170 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Teknologi
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Sharing ilmu coding web & mobile, tips hardware, dan gadget produktivitas.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 6: Olahraga -->
        <div onclick="promptLogin('Olahraga')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Olahraga">🏀</span>
              <span class="inline-flex items-center text-xs font-medium text-gray-600 bg-gray-100 group-hover:bg-blue-50 group-hover:text-blue-900 px-2.5 py-1 rounded-full transition-colors">
                👥 135 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Olahraga
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Jadwal sparring futsal & basket, workout harian, dan info kompetisi antarsekolah.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

        <!-- Card 7: Info Sekolah (Centered on 3rd row or spans nicely) -->
        <div onclick="promptLogin('Info Sekolah')" 
             class="group cursor-pointer bg-white rounded-lg border border-gray-200 p-6 shadow-sm hover:shadow-lg hover:border-yellow-400 transition-all duration-200 flex flex-col justify-between relative overflow-hidden md:col-span-2 lg:col-span-1">
          <div class="absolute top-0 left-0 h-1 w-full bg-transparent group-hover:bg-yellow-500 transition-colors"></div>
          <div>
            <div class="flex items-center justify-between mb-4">
              <span class="text-4xl" role="img" aria-label="Info Sekolah">📢</span>
              <span class="inline-flex items-center text-xs font-medium text-blue-900 bg-blue-50 px-2.5 py-1 rounded-full">
                👥 310 Anggota
              </span>
            </div>
            <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-900 transition-colors">
              Info Sekolah
            </h3>
            <p class="mt-1 text-sm text-gray-500 line-clamp-1">
              Pengumuman resmi OSIS, agenda ujian akademik, dan kegiatan ekstrakurikuler.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-blue-900 font-medium group-hover:translate-x-1 transition-transform">
            <span>Masuk untuk bergabung</span>
            <span>→</span>
          </div>
        </div>

      </div>

      <!-- Action Note under Grid -->
      <div class="mt-10 text-center">
        <p class="text-xs text-gray-500">
          💡 Seluruh warga sekolah yang telah terdaftar dapat bergabung ke semua komunitas secara bebas.
        </p>
      </div>
    </section>

    <!-- 4. HALAMAN TENTANG & PANDUAN FORUM SECTION -->
    <section id="tentang-panduan" class="py-16 md:py-20 bg-gray-100/70 border-t border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-12 sm:mb-14">
          <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-blue-900 tracking-tight">
            Tentang &amp; Panduan Forum
          </h2>
          <p class="mt-3 text-sm sm:text-base text-gray-600">
            Ketahui prinsip dasar keterbukaan, etika berdiskusi, serta tahapan awal untuk mulai berkontribusi aktif.
          </p>
        </div>

        <!-- 3 Equal Columns Layout using White Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-stretch">
          
          <!-- Card 1: Tentang Forum -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 sm:p-7 shadow-md flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-900 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Tentang Forum</h3>
              <p class="text-sm text-gray-600 leading-relaxed">
                ForumSiswa adalah ruang diskusi terbuka, aman, dan inklusif yang dirancang untuk memfasilitasi komunikasi kolaboratif antarsiswa dari berbagai jurusan dan tingkatan kelas.
              </p>
              <p class="mt-3 text-sm text-gray-600 leading-relaxed">
                Platform ini menjadi wadah pertukaran ilmu akademik, penyaluran hobi kreatif, serta pembentukan relasi positif sebelum melangkah ke dunia industri.
              </p>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 text-xs font-semibold text-blue-900 flex items-center gap-1.5">
              <span>🛡️</span> Ekosistem belajar terintegrasi
            </div>
          </div>

          <!-- Card 2: Aturan Komunitas -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 sm:p-7 shadow-md flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-900 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Aturan Komunitas</h3>
              <ul class="space-y-3 text-sm text-gray-600">
                <li class="flex items-start gap-2.5">
                  <span class="text-yellow-600 font-bold mt-0.5">•</span>
                  <span>Gunakan bahasa Indonesia yang santun, saling menghargai pendapat, dan budayakan apresiasi.</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="text-red-500 font-bold mt-0.5">•</span>
                  <span><strong>Dilarang keras</strong> menyebarkan konten bermuatan SARA, perundungan (cyberbullying), ujaran kebencian, atau hoaks.</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="text-red-500 font-bold mt-0.5">•</span>
                  <span><strong>Konsekuensi tegas:</strong> Setiap pelanggaran kode etik akan diproses sanksi penangguhan akun hingga laporan ke pihak kesiswaan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                  <span class="text-yellow-600 font-bold mt-0.5">•</span>
                  <span>Jaga kerahasiaan data pribadi akun dan posting topik sesuai kategori kamar diskusi.</span>
                </li>
              </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 text-xs font-semibold text-gray-500">
              Tertib &amp; bertutur kata baik demi nama baik almamater
            </div>
          </div>

          <!-- Card 3: Cara Bergabung -->
          <div class="bg-white rounded-lg border border-gray-200 p-6 sm:p-7 shadow-md flex flex-col justify-between">
            <div>
              <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-900 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
              </div>
              <h3 class="text-xl font-bold text-gray-900 mb-3">Cara Bergabung</h3>
              <ol class="space-y-4 text-sm text-gray-700">
                <li class="flex items-start gap-3">
                  <span class="w-6 h-6 rounded-full bg-blue-900 text-yellow-400 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">1</span>
                  <div>
                    <strong class="font-semibold text-gray-900">Siapkan NIS Resmi</strong>
                    <p class="text-gray-500 text-xs mt-0.5">Pastikan Nomor Induk Siswa telah aktif terdaftar di sistem data sekolah.</p>
                  </div>
                </li>
                <li class="flex items-start gap-3">
                  <span class="w-6 h-6 rounded-full bg-blue-900 text-yellow-400 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">2</span>
                  <div>
                    <strong class="font-semibold text-gray-900">Klik Daftar Akun</strong>
                    <p class="text-gray-500 text-xs mt-0.5">Lengkapi formulir pendaftaran, verifikasi email, dan atur kata sandi yang aman.</p>
                  </div>
                </li>
                <li class="flex items-start gap-3">
                  <span class="w-6 h-6 rounded-full bg-blue-900 text-yellow-400 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">3</span>
                  <div>
                    <strong class="font-semibold text-gray-900">Gabung &amp; Diskusi</strong>
                    <p class="text-gray-500 text-xs mt-0.5">Pilih komunitas favoritmu dan mulailah membuat postingan atau memberi solusi!</p>
                  </div>
                </li>
              </ol>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-100">
              <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="block w-full py-2.5 px-4 rounded-md bg-yellow-500 hover:bg-yellow-600 text-blue-900 text-xs font-bold text-center tracking-wide uppercase shadow-sm transition-colors">
                Mulai Pendaftaran Sekarang →
              </a>
            </div>
          </div>

        </div>

      </div>
    </section>

  </main>

  <!-- 5. FOOTER -->
  <footer class="bg-gray-900 text-gray-400 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
      <div class="flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
        <p class="font-medium text-gray-300">
          © 2026 ForumSiswa - SMK Wikrama Bogor
        </p>
      </div>
      <div class="flex items-center gap-6 text-xs text-gray-400">
        <a href="#komunitas" class="hover:text-white transition-colors">Daftar Komunitas</a>
        <a href="#tentang-panduan" class="hover:text-white transition-colors">Aturan Etika</a>
        <a href="mailto:admin@forumsiswa.sch.id" class="hover:text-white transition-colors">Kontak Administrator</a>
      </div>
    </div>
  </footer>

  <!-- SIMPLE INTERACTIVE LOGIN MODAL PROMPT -->
  <div id="login-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 text-center animate-in fade-in zoom-in-95 duration-200">
      <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-900 mx-auto flex items-center justify-center text-xl font-bold mb-4">
        🔐
      </div>
      <h4 class="text-xl font-bold text-gray-900" id="modal-title">Akses Khusus Warga Sekolah</h4>
      <p class="text-sm text-gray-600 mt-2" id="modal-desc">
        Silakan masuk menggunakan Nomor Induk Siswa (NIS) atau akun sekolah Anda untuk membuka ruang diskusi ini.
      </p>

      <div class="mt-6 flex flex-col gap-2.5">
        <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="w-full py-2.5 rounded-md bg-yellow-500 hover:bg-yellow-600 text-blue-900 font-semibold text-sm transition-colors text-center">
          Menuju Halaman Masuk
        </a>
        <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="w-full py-2.5 rounded-md border border-gray-300 hover:bg-gray-50 text-gray-700 font-medium text-sm transition-colors text-center">
          Daftar Akun Siswa Baru
        </a>
      </div>

      <button onclick="closeLoginModal()" class="mt-4 text-xs text-gray-400 hover:text-gray-600 font-medium">
        Tutup
      </button>
    </div>
  </div>

  <script>
    function openLoginModal(communityName) {
      const modal = document.getElementById('login-modal');
      const title = document.getElementById('modal-title');
      const desc = document.getElementById('modal-desc');
      if (communityName) {
        title.innerText = 'Gabung ke ' + communityName;
        desc.innerText = 'Anda perlu masuk dengan akun siswa ForumSiswa terlebih dahulu untuk berinteraksi di ruang ' + communityName + '.';
      } else {
        title.innerText = 'Akses Khusus Warga Sekolah';
        desc.innerText = 'Silakan masuk menggunakan Nomor Induk Siswa (NIS) atau akun sekolah Anda untuk membuka ruang diskusi ini.';
      }
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function promptLogin(communityName) {
      openLoginModal(communityName);
    }

    function closeLoginModal() {
      const modal = document.getElementById('login-modal');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    // Close on backdrop click
    document.getElementById('login-modal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeLoginModal();
      }
    });
  </script>

</body>
</html>
