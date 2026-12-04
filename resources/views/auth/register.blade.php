@extends('layouts.guest')

@section('title', 'Daftar Akun — ForumSiswa SMK Wikrama Bogor')

@push('head')
  <style>
    @layer base { 
      html, body { margin: 0; padding: 0; } 
      body { overscroll-behavior: none; } 
    } 
    ::-webkit-scrollbar { display: none; }
  </style>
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
            "surface-dim": "#cbdbf5", 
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
@endpush

@section('content')
  <main class="w-full min-h-screen grid grid-cols-1 lg:grid-cols-2 bg-background font-body-md text-body-md text-on-surface">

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
          <div class="w-full max-w-[400px] mx-auto bg-surface-container-lowest p-space-lg rounded-xl shadow-sm border border-outline-variant/30">
            
            <!-- Tab Navigation (Masuk / Daftar) -->
            <div class="flex items-center gap-space-lg pb-space-xs mb-space-lg">
              <a href="{{ route('login') }}" class="pb-space-xs font-label-md text-label-md text-outline hover:text-on-surface transition-colors cursor-pointer">
                Masuk
              </a>
              <div class="relative pb-space-xs">
                <span class="font-headline-sm text-title-md text-primary-container font-semibold cursor-default">
                  Daftar
                </span>
                <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-secondary-container rounded-full"></div>
              </div>
            </div>

            <!-- Title & Subtitle -->
            <div class="flex flex-col gap-space-xs mb-space-lg">
              <h2 class="font-headline-md text-headline-md text-primary-container leading-tight font-bold text-2xl">Buat Akun Baru</h2>
              <p class="font-body-md text-body-md text-on-surface-variant">Daftarkan diri Anda untuk mulai berdiskusi</p>
            </div>

            <!-- Registration Form Stack (gap-16px / space-md, 4px label-to-input gap) -->
            <form class="flex flex-col gap-space-md" method="POST" action="{{ route('register') }}">
              @csrf

              <!-- Field 1: Nama Lengkap -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface font-medium" for="reg-fullname">
                  Nama Lengkap
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface text-body-md placeholder:text-outline/70 shadow-sm border border-outline-variant/50 focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all" 
                    id="reg-fullname" 
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama lengkap sesuai data siswa" 
                    type="text"
                    required
                    autofocus
                  />
                </div>
                @error('name')
                  <p class="font-helper-text text-helper-text text-error text-xs mt-0.5">{{ $message }}</p>
                @enderror
              </div>

              <!-- Field 2: NIS -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md {{ $errors->has('nis') ? 'text-error' : 'text-on-surface' }} font-medium flex items-center justify-between" for="reg-nis">
                  <span>NIS</span>
                  @if($errors->has('nis'))
                    <span class="font-helper-text text-helper-text text-error font-medium text-xs">Data bentrok</span>
                  @endif
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 pl-4 pr-10 rounded-lg {{ $errors->has('nis') ? 'bg-error-container/30 border border-error/40 text-on-surface' : 'bg-surface-container-lowest border border-outline-variant/50 text-on-surface' }} text-body-md font-medium shadow-sm focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all" 
                    id="reg-nis" 
                    name="nis"
                    type="text" 
                    value="{{ old('nis') }}"
                    placeholder="Nomor Induk Siswa"
                    required
                  />
                  @if($errors->has('nis'))
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-error">
                      <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">error</span>
                    </div>
                  @endif
                </div>
                @if($errors->has('nis'))
                  <p class="font-helper-text text-helper-text text-error flex items-center gap-1 text-xs mt-0.5">
                    {{ $errors->first('nis') }}
                  </p>
                @endif
              </div>

              <!-- Field 3: Email -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface font-medium" for="reg-email">
                  Email
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface text-body-md placeholder:text-outline/70 shadow-sm border border-outline-variant/50 focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all" 
                    id="reg-email" 
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@sekolah.sch.id" 
                    type="email"
                    required
                  />
                </div>
                @error('email')
                  <p class="font-helper-text text-helper-text text-error text-xs mt-0.5">{{ $message }}</p>
                @enderror
              </div>

              <!-- Field 4: Username -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface font-medium" for="reg-username">
                  Username (Tampil di Forum)
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface text-body-md placeholder:text-outline/70 shadow-sm border border-outline-variant/50 focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all" 
                    id="reg-username" 
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="contoh: siswa_hebat" 
                    type="text"
                    required
                  />
                </div>
                @error('username')
                  <p class="font-helper-text text-helper-text text-error text-xs mt-0.5">{{ $message }}</p>
                @enderror
              </div>

              <!-- Field 5: Password -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md {{ $errors->has('password') ? 'text-error' : 'text-on-surface' }} font-medium flex items-center justify-between" for="reg-password">
                  <span>Password</span>
                  @if($errors->has('password'))
                    <span class="font-helper-text text-helper-text text-error font-medium text-xs">Terlalu pendek</span>
                  @endif
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 pl-4 pr-10 rounded-lg {{ $errors->has('password') ? 'bg-error-container/30 border border-error/40' : 'bg-surface-container-lowest border border-outline-variant/50' }} text-on-surface text-body-md shadow-sm focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all font-mono tracking-widest" 
                    id="reg-password" 
                    name="password"
                    type="password" 
                    placeholder="Minimal 8 karakter"
                    required
                  />
                  <button 
                    aria-label="Toggle password visibility" 
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-on-surface cursor-pointer transition-colors" 
                    onclick="const p = document.getElementById('reg-password'); const icon = this.querySelector('span'); if (p.type === 'password') { p.type = 'text'; icon.textContent = 'visibility_off'; } else { p.type = 'password'; icon.textContent = 'visibility'; }" 
                    type="button"
                  >
                    <span class="material-symbols-outlined text-[20px]">visibility</span>
                  </button>
                </div>
                @if($errors->has('password'))
                  <p class="font-helper-text text-helper-text text-error flex items-center gap-1 text-xs mt-0.5">
                    {{ $errors->first('password') }}
                  </p>
                @endif
              </div>

              <!-- Field 6: Konfirmasi Password -->
              <div class="flex flex-col gap-space-xs">
                <label class="font-label-md text-label-md text-on-surface font-medium" for="reg-confirm-password">
                  Konfirmasi Password
                </label>
                <div class="relative">
                  <input 
                    class="w-full h-12 px-4 rounded-lg bg-surface-container-lowest text-on-surface text-body-md placeholder:text-outline/70 shadow-sm border border-outline-variant/50 focus:outline-none focus:border-secondary-container focus:bg-surface-container-low transition-all font-mono tracking-widest" 
                    id="reg-confirm-password" 
                    name="password_confirmation"
                    placeholder="Ulangi password baru" 
                    type="password"
                    required
                  />
                </div>
              </div>

              <!-- Field: Komunitas Minat (Opsional, Maksimal 5) -->
              @if(isset($communities) && $communities->isNotEmpty())
                <div class="flex flex-col gap-space-xs">
                  <label class="font-label-md text-label-md text-on-surface font-medium">
                    Pilih Komunitas Minat <span class="text-xs text-outline font-normal">(opsional, maks. 5)</span>
                  </label>
                  <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2 rounded-lg border border-outline-variant/50 bg-surface-container-lowest">
                    @foreach($communities as $community)
                      <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer p-1 rounded hover:bg-surface-container-low">
                        <input
                          type="checkbox"
                          name="communities[]"
                          value="{{ $community->id }}"
                          @checked(in_array($community->id, old('communities', [])))
                          class="w-4 h-4 rounded text-primary-container accent-primary-container"
                        />
                        <span class="truncate">{{ $community->icon ?: '💬' }} {{ $community->name }}</span>
                      </label>
                    @endforeach
                  </div>
                  @error('communities')
                    <p class="font-helper-text text-helper-text text-error">{{ $message }}</p>
                  @enderror
                </div>
              @endif

              <!-- CTA Button -->
              <div class="pt-space-xs">
                <button 
                  class="w-full h-12 rounded-lg bg-secondary-container hover:bg-secondary-fixed-dim text-primary-container font-headline-sm text-title-md flex items-center justify-center gap-space-xs shadow-sm hover:shadow-md transition-all cursor-pointer font-bold active:scale-[0.99]" 
                  type="submit"
                >
                  <span>Daftar</span>
                  <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </button>
              </div>

              <!-- Terms & Agreement Note -->
              <p class="font-helper-text text-helper-text text-outline text-center leading-relaxed text-xs">
                Dengan mendaftar, Anda menyetujui <a class="text-primary-container font-medium hover:underline" href="{{ route('home') }}#tentang-panduan">Tata Tertib</a> &amp; <a class="text-primary-container font-medium hover:underline" href="{{ route('home') }}#tentang-panduan">Kode Etik ForumSiswa</a>.
              </p>
            </form>

            <!-- Alternative Sign In Link -->
            <div class="mt-space-lg pt-space-md flex items-center justify-center gap-space-xs text-center border-t border-outline-variant/20 text-xs">
              <span class="font-body-md text-body-md text-on-surface-variant">Sudah memiliki akun?</span>
              <a class="font-label-md text-label-md text-primary-container font-semibold hover:underline" href="{{ route('login') }}">Masuk Sekarang</a>
            </div>

          </div>
        </div>

      </div>
    </section>

  </main>
@endsection
