<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Masuk — ForumSiswa SMK Wikrama Bogor</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
  <style>
    @layer base { 
      html, body { margin: 0; padding: 0; } 
      body { overscroll-behavior: none; } 
    } 
    ::-webkit-scrollbar { display: none; }
  </style>
  <script src="https://cdn.tailwindcss.com"></script>
  <script id="tailwind-config">
    tailwind.config = { 
      darkMode: "class", 
      theme: { 
        extend: { 
          colors: { 
            "tertiary": "#5d0004", 
            "surface-tint": "#4059aa", 
            "tertiary-fixed": "#ffdad6", 
            "on-tertiary-fixed-variant": "#93000b", 
            "primary-fixed-dim": "#b6c4ff", 
            "primary-container": "#1e3a8a", 
            "surface-bright": "#f8f9ff", 
            "background": "#f8f9ff", 
            "outline": "#757682", 
            "secondary-fixed": "#ffddb8", 
            "on-primary": "#ffffff", 
            "on-tertiary": "#ffffff", 
            "on-surface-variant": "#444651", 
            "inverse-surface": "#213145", 
            "error": "#ba1a1a", 
            "on-secondary-fixed-variant": "#653e00", 
            "tertiary-container": "#87000a", 
            "on-secondary-fixed": "#2a1700", 
            "surface-container-low": "#eff4ff", 
            "on-error-container": "#93000a", 
            "secondary-container": "#fea619", 
            "primary-fixed": "#dce1ff", 
            "on-tertiary-fixed": "#410002", 
            "on-error": "#ffffff", 
            "surface-container-highest": "#d3e4fe", 
            "on-primary-fixed": "#00164e", 
            "on-background": "#0b1c30", 
            "tertiary-fixed-dim": "#ffb4ab", 
            "surface": "#f8f9ff", 
            "surface-container": "#e5eeff", 
            "inverse-primary": "#b6c4ff", 
            "secondary": "#855300", 
            "on-secondary": "#ffffff", 
            "outline-variant": "#c5c5d3", 
            "surface-container-high": "#dce9ff", 
            "inverse-on-surface": "#eaf1ff", 
            "surface-variant": "#d3e4fe", 
            "error-container": "#ffdad6", 
            "on-tertiary-container": "#ff8b80", 
            "on-secondary-container": "#684000", 
            "surface-container-lowest": "#ffffff", 
            "surface-dim": "cbdbf5", 
            "primary": "#00236f", 
            "secondary-fixed-dim": "#ffb95f", 
            "on-surface": "#0b1c30", 
            "on-primary-fixed-variant": "#264191", 
            "on-primary-container": "#90a8ff" 
          }, 
          borderRadius: { 
            "DEFAULT": "0.25rem", 
            "lg": "0.5rem", 
            "xl": "0.75rem", 
            "full": "9999px" 
          }, 
          spacing: { 
            "margin": "1rem", 
            "gutter": "1rem", 
            "margin-desktop": "3rem", 
            "space-md": "1rem", 
            "gutter-desktop": "2rem", 
            "space-xs": "0.25rem", 
            "space-xl": "2rem", 
            "space-lg": "1.5rem", 
            "space-sm": "0.5rem" 
          }, 
          fontFamily: { 
            sans: ["Inter", "sans-serif"],
            "label-sm": ["Inter"], 
            "label-md": ["Inter"], 
            "headline-lg-mobile": ["Inter"], 
            "headline-lg": ["Inter"], 
            "headline-sm": ["Inter"], 
            "title-md": ["Inter"], 
            "body-md": ["Inter"], 
            "headline-md": ["Inter"], 
            "helper-text": ["Inter"] 
          }, 
          fontSize: { 
            "label-sm": ["12px", { "lineHeight": "16px", "fontWeight": "500" }], 
            "label-md": ["14px", { "lineHeight": "20px", "fontWeight": "500" }], 
            "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "700" }], 
            "headline-lg": ["30px", { "lineHeight": "38px", "fontWeight": "700" }], 
            "headline-sm": ["20px", { "lineHeight": "28px", "fontWeight": "600" }], 
            "title-md": ["16px", { "lineHeight": "24px", "fontWeight": "600" }], 
            "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }], 
            "headline-md": ["24px", { "lineHeight": "32px", "fontWeight": "600" }], 
            "helper-text": ["12px", { "lineHeight": "16px", "fontWeight": "400" }] 
          } 
        } 
      } 
    };
  </script>
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased">
  <main class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-2">
    
    <!-- Left Branded Panel (Desktop >= 1024px) -->
    <aside class="hidden lg:flex flex-col justify-between bg-primary-container p-margin-desktop text-on-primary select-none">
      <div class="flex items-center gap-space-sm">
        <a href="{{ route('home') }}" class="flex items-center gap-space-sm">
          <div class="w-10 h-10 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary-container">
            <span class="material-symbols-outlined text-[24px]">school</span>
          </div>
          <span class="font-headline-sm text-headline-sm tracking-tight text-on-primary font-bold text-xl">ForumSiswa</span>
        </a>
      </div>

      <div class="flex flex-col gap-space-lg max-w-lg">
        <div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-primary/40 backdrop-blur-sm border border-primary-fixed-dim/20 text-primary-fixed w-fit">
          <span class="material-symbols-outlined text-[16px]">verified</span>
          <span class="font-label-sm text-label-sm">Komunitas Pelajar Terbesar di Indonesia</span>
        </div>
        <div class="space-y-space-sm">
          <h1 class="font-headline-lg text-headline-lg text-on-primary leading-tight font-bold text-3xl">Wadah Kolaborasi &amp; Prestasi Akademik Mahasiswa</h1>
          <p class="font-body-md text-body-md text-primary-fixed opacity-90 leading-relaxed">
            Bergabunglah bersama ribuan siswa, mentor, dan akademisi untuk berbagi wawasan, berdiskusi materi ilmiah, serta membuka peluang masa depan cerah.
          </p>
        </div>
        <div class="grid grid-cols-2 gap-space-md pt-space-sm">
          <div class="flex items-center gap-space-sm">
            <div class="w-8 h-8 rounded-full bg-primary-fixed/20 flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px] text-primary-fixed">forum</span>
            </div>
            <div>
              <p class="font-title-md text-title-md text-on-primary font-bold">50k+</p>
              <p class="font-label-sm text-label-sm text-primary-fixed opacity-80">Diskusi Aktif</p>
            </div>
          </div>
          <div class="flex items-center gap-space-sm">
            <div class="w-8 h-8 rounded-full bg-primary-fixed/20 flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px] text-primary-fixed">groups</span>
            </div>
            <div>
              <p class="font-title-md text-title-md text-on-primary font-bold">120k+</p>
              <p class="font-label-sm text-label-sm text-primary-fixed opacity-80">Siswa &amp; Mahasiswa</p>
            </div>
          </div>
        </div>
      </div>

      <div class="flex items-center justify-between text-primary-fixed opacity-75 font-helper-text text-helper-text pt-space-lg">
        <span>© 2026 ForumSiswa. Hak cipta dilindungi.</span>
        <div class="flex items-center gap-space-md">
          <a href="{{ route('home') }}#tentang-panduan" class="cursor-pointer hover:underline">Privasi</a>
          <a href="{{ route('home') }}#tentang-panduan" class="cursor-pointer hover:underline">Ketentuan Layanan</a>
        </div>
      </div>
    </aside>

    <!-- Right Authentication Form Panel -->
    <section class="w-full flex items-center justify-center bg-surface-bright px-gutter-desktop py-space-xl">
      <div class="w-full max-w-[440px]">
        
        <!-- Mobile Logo Header -->
        <div class="lg:hidden flex items-center justify-center gap-space-sm mb-space-lg">
          <a href="{{ route('home') }}" class="flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-lg bg-secondary-container flex items-center justify-center text-on-secondary-container">
              <span class="material-symbols-outlined text-[20px]">school</span>
            </div>
            <span class="font-headline-sm text-headline-sm tracking-tight text-primary-container font-bold">ForumSiswa</span>
          </a>
        </div>

        <div class="flex flex-col w-full">
          <div class="w-full min-h-[calc(100vh-4rem)] flex flex-col justify-center py-space-md">
            
            <!-- Top Nav Tabs Switcher (Masuk / Daftar) -->
            <div class="flex items-center justify-start gap-space-lg mb-space-lg border-b border-outline-variant/30">
              <button class="relative pb-space-sm font-title-md text-title-md text-primary-container font-semibold flex items-center gap-space-xs transition-colors cursor-default" type="button">
                <span>Masuk</span>
                <!-- 3px Solid Amber Active Underline Indicator -->
                <span class="absolute bottom-0 left-0 right-0 h-[3px] bg-secondary-container rounded-full"></span>
              </button>
              <a href="{{ route('register') }}" class="relative pb-space-sm font-title-md text-title-md text-outline hover:text-on-surface transition-colors">
                <span>Daftar Akun</span>
              </a>
            </div>

            <!-- Title & Subtitle Header -->
            <div class="space-y-space-xs mb-space-lg">
              <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight font-bold text-2xl">Selamat Datang Kembali</h2>
              <p class="font-body-md text-body-md text-on-surface-variant">Masuk dengan akun sekolah resmi atau Nomor Induk Siswa (NIS) Anda.</p>
            </div>

            <!-- Error State Alert Notification Box -->
            @if ($errors->any())
              <div class="bg-error-container/40 p-space-md rounded-lg flex items-start gap-space-sm mb-space-md border border-error/20">
                <span class="material-symbols-outlined text-error text-[20px] shrink-0 mt-0.5" style="font-variation-settings: 'FILL' 1;">error</span>
                <div class="flex flex-col">
                  <p class="font-label-md text-label-md text-on-error-container font-semibold">
                    {{ $errors->first() }}
                  </p>
                  <p class="font-helper-text text-helper-text text-error font-normal mt-0.5">
                    Pastikan NIS dan sandi akun sekolah sudah terdaftar dan aktif.
                  </p>
                </div>
              </div>
            @endif

            @if (session('success'))
              <div class="bg-emerald-50 text-emerald-800 p-space-md rounded-lg flex items-start gap-space-sm mb-space-md border border-emerald-200">
                <span class="material-symbols-outlined text-emerald-600 text-[20px] shrink-0 mt-0.5">check_circle</span>
                <p class="font-label-md text-label-md font-semibold">{{ session('success') }}</p>
              </div>
            @endif

            <!-- Main Authentication Form Stack (Strict 16px vertical gap between form groups) -->
            <form class="space-y-space-md" method="POST" action="{{ route('login') }}">
              @csrf

              <!-- Field 1: Username / NIS -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface-variant font-medium" for="nis_input">
                  Username / NIS
                </label>
                <div class="relative flex items-center">
                  <input 
                    class="w-full h-12 px-space-md rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none transition-shadow shadow-sm border border-outline-variant/50 focus:border-secondary-container focus:shadow-[0_0_0_2px_#fea619,0_0_0_4px_rgba(254,166,25,0.25)]" 
                    id="nis_input" 
                    name="login"
                    placeholder="Masukkan Username atau NIS" 
                    type="text" 
                    value="{{ old('login') }}"
                    required
                    autofocus
                  />
                  <span class="material-symbols-outlined text-outline absolute right-3 text-[20px] pointer-events-none">badge</span>
                </div>
              </div>

              <!-- Field 2: Password with Forgot Link -->
              <div class="flex flex-col gap-space-xs">
                <div class="flex items-center justify-between">
                  <label class="font-label-md text-label-md text-on-surface-variant font-medium" for="password_input">
                    Password
                  </label>
                  <a class="font-helper-text text-helper-text text-primary-container font-semibold hover:underline" href="{{ route('home') }}#tentang-panduan">
                    Lupa Password?
                  </a>
                </div>
                <div class="relative flex items-center">
                  <input 
                    class="w-full h-12 pl-space-md pr-11 rounded-lg bg-surface-container-lowest text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none transition-shadow shadow-sm border border-outline-variant/50 focus:border-secondary-container focus:shadow-[0_0_0_2px_#fea619,0_0_0_4px_rgba(254,166,25,0.25)]" 
                    id="password_input" 
                    name="password"
                    placeholder="Ketik kata sandi Anda" 
                    type="password" 
                    required
                  />
                  <button 
                    aria-label="Toggle password visibility" 
                    class="absolute right-3 text-outline hover:text-on-surface p-1 flex items-center justify-center transition-colors focus:outline-none" 
                    id="togglePassword" 
                    type="button"
                    onclick="const p = document.getElementById('password_input'); const i = this.querySelector('span'); if(p.type === 'password'){ p.type = 'text'; i.innerText = 'visibility_off'; } else { p.type = 'password'; i.innerText = 'visibility'; }"
                  >
                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                  </button>
                </div>
              </div>

              <!-- Remember Me Checkbox -->
              <div class="flex items-center justify-between pt-space-xs">
                <label class="flex items-center gap-space-sm cursor-pointer select-none">
                  <input 
                    name="remember" 
                    class="w-4 h-4 rounded text-primary-container accent-primary-container cursor-pointer focus:outline-none focus:ring-2 focus:ring-secondary-container" 
                    type="checkbox"
                  />
                  <span class="font-label-md text-label-md text-on-surface-variant font-normal">Ingat saya di perangkat ini</span>
                </label>
              </div>

              <!-- Primary CTA: Amber Fill with Navy Bold Typography -->
              <button 
                class="w-full h-12 rounded-lg bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-title-md text-title-md font-bold tracking-wide flex items-center justify-center gap-space-sm shadow-md transition-all active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-secondary-container cursor-pointer" 
                type="submit"
              >
                <span>Masuk</span>
                <span class="material-symbols-outlined text-[20px] font-bold">arrow_forward</span>
              </button>

              <!-- OR Divider -->
              <div class="relative flex items-center justify-center my-space-md py-space-xs">
                <div class="w-full h-px bg-outline-variant/40"></div>
                <span class="absolute bg-surface-bright px-space-md font-label-sm text-label-sm uppercase tracking-wider text-outline text-xs">
                  Atau Masuk Dengan
                </span>
              </div>

              <!-- Secondary SSO Auth Button (Belajar.id / Google Madrasah) -->
              <button 
                class="w-full h-12 rounded-lg bg-surface-container-lowest hover:bg-surface-container text-on-surface font-label-md text-label-md font-semibold flex items-center justify-center gap-space-md shadow-sm border border-outline-variant/30 transition-colors focus:outline-none cursor-pointer" 
                type="button"
                onclick="alert('Akses SSO Google Madrasah / Belajar.id dikelola melalui verifikasi NIS sekolah.')"
              >
                <svg class="w-5 h-5 shrink-0" viewbox="0 0 24 24">
                  <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                  <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                  <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"></path>
                  <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"></path>
                </svg>
                <span>Akun Belajar.id / Google Madrasah</span>
              </button>
            </form>

            <!-- Support Help Anchor Footer -->
            <div class="mt-space-xl pt-space-md text-center">
              <p class="font-helper-text text-helper-text text-on-surface-variant text-xs">
                Butuh bantuan aktivasi akun sekolah? 
                <a class="font-semibold text-primary-container hover:underline inline-flex items-center gap-0.5 ml-1" href="{{ route('home') }}#tentang-panduan">
                  Hubungi Administrator
                  <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                </a>
              </p>
            </div>

          </div>
        </div>

      </div>
    </section>

  </main>
</body>
</html>
