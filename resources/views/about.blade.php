@extends(auth()->check() ? 'layouts.app' : 'layouts.guest')

@section('title', 'Tentang & Panduan - ForumSiswa')

@section('content')
  @guest
    <header class="sticky top-0 z-40 bg-white border-b border-gray-200 shadow-sm">
      <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <div class="w-9 h-9 rounded-lg bg-brand-navy flex items-center justify-center text-white font-bold">FS</div>
          <span class="text-xl font-bold text-brand-navy tracking-tight">ForumSiswa</span>
        </a>
        <div class="flex items-center gap-3 text-sm font-semibold">
          <a href="{{ route('login') }}" class="text-gray-700 hover:text-brand-navy">Masuk</a>
          <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-brand-navy px-4 py-2 rounded-md transition">Daftar</a>
        </div>
      </div>
    </header>
  @endguest

  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full space-y-8">
    <!-- Hero -->
    <section class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-8 text-white shadow-sm">
      <span class="bg-amber-400/20 text-amber-300 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full border border-amber-300/30">
        TENTANG &amp; PANDUAN FORUM
      </span>
      <h1 class="text-3xl font-bold mt-3 mb-2">Apa itu ForumSiswa?</h1>
      <p class="text-blue-100 text-sm leading-relaxed max-w-3xl">
        ForumSiswa adalah ruang diskusi resmi berbasis komunitas bagi siswa untuk bertanya materi pelajaran, berbagi karya, berkolaborasi dalam proyek, dan membangun budaya belajar yang positif di lingkungan sekolah.
      </p>
    </section>

    <!-- Cara Memulai -->
    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
      <h2 class="text-xl font-bold text-brand-navy">Cara Memulai</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100 space-y-1">
          <p class="font-bold text-gray-900">1. Daftar &amp; Masuk</p>
          <p class="text-gray-600 text-xs leading-relaxed">Daftarkan akun menggunakan NIS sekolah, username, dan email aktif, lalu masuk ke dashboard forum.</p>
        </div>
        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100 space-y-1">
          <p class="font-bold text-gray-900">2. Gabung Komunitas &amp; Buat Post</p>
          <p class="text-gray-600 text-xs leading-relaxed">Pilih komunitas sesuai minat atau jurusanmu, lalu mulai bagikan pertanyaan maupun materi diskusi.</p>
        </div>
        <div class="p-4 rounded-lg bg-gray-50 border border-gray-100 space-y-1">
          <p class="font-bold text-gray-900">3. Komentar, Like, &amp; Lapor</p>
          <p class="text-gray-600 text-xs leading-relaxed">Berikan tanggapan melalui komentar, apresiasi lewat like, dan laporkan konten yang melanggar aturan.</p>
        </div>
      </div>
    </section>

    <!-- Aturan Komunitas -->
    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-3">
      <h2 class="text-xl font-bold text-brand-navy">Aturan Komunitas</h2>
      <ul class="space-y-2 text-sm text-gray-700 list-disc list-inside">
        <li><strong>Dilarang Spam:</strong> Jangan mengirim promosi komersial, tautan tidak relevan, atau pesan berulang.</li>
        <li><strong>Dilarang Ujaran Kebencian:</strong> Hormati sesama warga sekolah; konten SARA, perundungan, atau penghinaan akan ditindak tegas.</li>
        <li><strong>Konten Tidak Pantas:</strong> Dilarang mengunggah konten kasar, vulgar, atau melanggar tata tertib sekolah.</li>
      </ul>
    </section>

    <!-- Sistem XP & Ambang Level -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
        <h2 class="text-lg font-bold text-brand-navy">Sistem Poin (XP)</h2>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-2.5">Aktivitas</th>
              <th class="px-4 py-2.5 text-right">Poin</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr>
              <td class="px-4 py-2.5 text-gray-700">Membuat Post <span class="text-xs text-gray-500">(maksimal 3 post pertama per hari)</span></td>
              <td class="px-4 py-2.5 text-right font-bold text-emerald-600">+1 EXP</td>
            </tr>
            <tr>
              <td class="px-4 py-2.5 text-gray-700">Membuat Komentar</td>
              <td class="px-4 py-2.5 text-right font-bold text-gray-500">0 EXP</td>
            </tr>
            <tr>
              <td class="px-4 py-2.5 text-gray-700">Post atau Komentar di-like orang lain</td>
              <td class="px-4 py-2.5 text-right font-bold text-emerald-600">+2 EXP</td>
            </tr>
            <tr>
              <td class="px-4 py-2.5 text-gray-700">Like pada Post atau Komentar dibatalkan (unlike)</td>
              <td class="px-4 py-2.5 text-right font-bold text-rose-600">-2 EXP</td>
            </tr>
            <tr>
              <td class="px-4 py-2.5 text-gray-700">Konten dihapus/takedown oleh Moderator</td>
              <td class="px-4 py-2.5 text-right font-bold text-rose-600">Tarik semua EXP like + {{ \App\Models\PointLog::TAKEDOWN_PENALTY }} EXP</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
        <h2 class="text-lg font-bold text-brand-navy">Ambang Batas Level</h2>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-2.5">Level</th>
              <th class="px-4 py-2.5 text-right">Minimal Poin</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach(\App\Models\User::LEVEL_THRESHOLDS as $index => $minPoints)
              <tr>
                <td class="px-4 py-2.5 font-semibold text-brand-navy">Level {{ $index + 1 }}</td>
                <td class="px-4 py-2.5 text-right text-gray-700">{{ number_format($minPoints) }} XP</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <!-- FAQ Singkat -->
    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-4">
      <h2 class="text-xl font-bold text-brand-navy">FAQ Singkat</h2>
      <div class="space-y-3 text-sm">
        <div>
          <p class="font-semibold text-gray-900">Bagaimana cara membuat diskusi di komunitas?</p>
          <p class="text-gray-600 text-xs mt-0.5">Anda harus bergabung ke komunitas tujuan terlebih dahulu melalui halaman Komunitas sebelum dapat membuat postingan.</p>
        </div>
        <div>
          <p class="font-semibold text-gray-900">Mengapa poin saya bisa berkurang?</p>
          <p class="text-gray-600 text-xs mt-0.5">Poin berkurang jika like pada post atau komentar Anda di-unlike (-2 EXP) atau jika konten Anda melanggar aturan dan diturunkan/takedown oleh moderator (seluruh EXP dari like konten tersebut ditarik kembali ditambah penalti {{ \App\Models\PointLog::TAKEDOWN_PENALTY }} EXP).</p>
        </div>
        <div>
          <p class="font-semibold text-gray-900">Lupa password atau kendala NIS?</p>
          <p class="text-gray-600 text-xs mt-0.5">Silakan hubungi administrator sekolah melalui email <a href="mailto:admin@forumsiswa.sch.id" class="text-brand-navy underline">admin@forumsiswa.sch.id</a>.</p>
        </div>
      </div>
    </section>
  </div>
@endsection
