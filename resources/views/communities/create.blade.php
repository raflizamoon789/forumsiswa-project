<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Tambah Komunitas - ForumSiswa</title>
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

  <!-- Top Navbar -->
  <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <a class="flex items-center gap-2.5 group" href="{{ route('communities.index') }}">
          <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white shadow-sm">
            <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 24 24">
              <path d="M12 2L1 7l11 5 9-4.09V17h2V7L12 2zM3.45 8.15L12 12.04l8.55-3.89L12 4.15 3.45 8.15zM5 11.23v4.61c0 2.84 3.13 5.16 7 5.16s7-2.32 7-5.16v-4.61l-7 3.18-7-3.18z"></path>
            </svg>
          </div>
          <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
        </a>
      </div>

      <a href="{{ route('communities.index') }}" class="text-sm font-semibold text-gray-500 hover:text-brand-navy flex items-center gap-1">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        <span>Kembali ke Daftar Komunitas</span>
      </a>
    </div>
  </header>

  <!-- Main Content Form Container -->
  <main class="max-w-2xl mx-auto px-4 py-10 w-full flex-1">
    
    <div class="mb-6">
      <nav class="flex items-center gap-2 text-xs font-medium text-gray-500 mb-2">
        <a href="{{ route('posts.index') }}" class="hover:text-brand-navy">Beranda</a>
        <span>›</span>
        <a href="{{ route('communities.index') }}" class="hover:text-brand-navy">Data Master Komunitas</a>
        <span>›</span>
        <span class="text-brand-navy font-bold">Tambah Baru</span>
      </nav>
      <h1 class="text-2xl font-bold text-brand-navy">Tambah Komunitas Baru</h1>
      <p class="text-sm text-gray-600 mt-1">
        Buat kategori komunitas baru untuk wadah diskusi siswa sesuai minat & bakat.
      </p>
    </div>

    <!-- Card Form -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sm:p-8">
      
      @if ($errors->any())
        <div class="mb-6 p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
          <p class="font-bold mb-1">Terdapat kesalahan pengisian data:</p>
          <ul class="list-disc list-inside space-y-1 text-xs">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('communities.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Name Input -->
        <div>
          <label for="name" class="block text-sm font-medium text-brand-navy mb-1.5">
            Nama Komunitas <span class="text-rose-500">*</span>
          </label>
          <input type="text" 
                 name="name" 
                 id="name" 
                 value="{{ old('name') }}" 
                 required 
                 maxlength="50"
                 placeholder="Contoh: Robotika & IoT, Animasi 3D, English Club"
                 class="w-full px-3.5 py-2.5 bg-white border @error('name') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition shadow-sm">
          <p class="text-[11px] text-gray-400 mt-1">Maksimal 50 karakter dan harus unik.</p>
        </div>

        <!-- Icon Emoji Input -->
        <div>
          <label for="icon" class="block text-sm font-medium text-brand-navy mb-1.5">
            Ikon Emoji <span class="text-rose-500">*</span>
          </label>
          <div class="flex items-center gap-3">
            <input type="text" 
                   name="icon" 
                   id="icon" 
                   value="{{ old('icon', '💬') }}" 
                   required 
                   maxlength="50"
                   placeholder="Contoh: 🤖 atau 🎨"
                   class="w-24 px-3.5 py-2.5 text-center text-xl bg-white border @error('icon') border-rose-500 @else border-gray-300 @enderror rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition shadow-sm">
            <span class="text-xs text-gray-500">
              Ketik emoji atau pilih: 
              <button type="button" onclick="document.getElementById('icon').value='💻'" class="hover:scale-125 transition text-base">💻</button>
              <button type="button" onclick="document.getElementById('icon').value='🎮'" class="hover:scale-125 transition text-base">🎮</button>
              <button type="button" onclick="document.getElementById('icon').value='🎨'" class="hover:scale-125 transition text-base">🎨</button>
              <button type="button" onclick="document.getElementById('icon').value='🤖'" class="hover:scale-125 transition text-base">🤖</button>
              <button type="button" onclick="document.getElementById('icon').value='📚'" class="hover:scale-125 transition text-base">📚</button>
              <button type="button" onclick="document.getElementById('icon').value='⚽'" class="hover:scale-125 transition text-base">⚽</button>
              <button type="button" onclick="document.getElementById('icon').value='🎵'" class="hover:scale-125 transition text-base">🎵</button>
            </span>
          </div>
        </div>

        <!-- Description Input -->
        <div>
          <label for="description" class="block text-sm font-medium text-brand-navy mb-1.5">
            Deskripsi Komunitas <span class="text-rose-500">*</span>
          </label>
          <textarea name="description" 
                    id="description" 
                    rows="4" 
                    required 
                    maxlength="200"
                    placeholder="Tuliskan tujuan komunitas, topik diskusi yang dibahas, dan aturan khusus komunitas ini..."
                    class="w-full p-3 bg-white border @error('description') border-rose-500 @else border-gray-300 @enderror rounded-lg text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500 transition shadow-sm resize-none">{{ old('description') }}</textarea>
          <p class="text-[11px] text-gray-400 mt-1">Maksimal 200 karakter.</p>
        </div>

        <!-- Submit & Cancel Buttons -->
        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
          <a href="{{ route('communities.index') }}" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-100 rounded-lg transition">
            Batal
          </a>
          <button type="submit" class="px-6 py-2.5 text-sm font-bold bg-yellow-500 hover:bg-yellow-600 text-brand-navy rounded-lg shadow-sm transition active:scale-[0.98]">
            Simpan Komunitas Baru
          </button>
        </div>
      </form>
    </div>

  </main>
</body>
</html>
