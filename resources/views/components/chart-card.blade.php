@props(['title', 'id', 'height' => 'h-64'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-gray-200 p-5 shadow-sm flex flex-col']) }}>
  <h2 class="text-sm font-bold text-brand-navy mb-4">{{ $title }}</h2>

  <div class="relative {{ $height }} w-full">
    <canvas id="{{ $id }}"></canvas>

    <div id="{{ $id }}-empty" class="hidden absolute inset-0 flex items-center justify-center text-sm text-gray-400">
      Belum ada data
    </div>

    <div id="{{ $id }}-error" class="hidden absolute inset-0 flex items-center justify-center text-sm text-rose-600">
      Gagal memuat grafik
    </div>
  </div>
</div>
