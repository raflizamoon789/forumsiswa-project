<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'ForumSiswa')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    body {
      font-family: 'Inter', sans-serif;
    }
    [x-cloak] { display: none !important; }
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
  </style>
  @stack('head')
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex flex-col">

  <x-navbar />

  <x-alert />

  <main class="flex-1 w-full">
    @yield('content')
  </main>

  <footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-400">
      <p>© 2026 ForumSiswa. Hak cipta dilindungi.</p>
      <div class="flex items-center gap-4">
        <a href="{{ route('about') }}" class="hover:text-gray-600 transition">Tentang &amp; Panduan</a>
        <a href="mailto:admin@forumsiswa.sch.id" class="hover:text-gray-600 transition">Bantuan Admin</a>
      </div>
    </div>
  </footer>

  @stack('scripts')
</body>
</html>
