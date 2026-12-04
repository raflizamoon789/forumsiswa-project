@extends('layouts.app')

@section('title', 'Leaderboard Siswa - ForumSiswa')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-6 sm:p-8 text-white shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <span class="bg-amber-400/20 text-amber-300 font-bold text-xs uppercase tracking-wider px-3 py-1 rounded-full border border-amber-300/30">
          PERINGKAT KEAKTIFAN
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold mt-3">Leaderboard Siswa</h1>
        <p class="text-blue-100 text-sm mt-1">10 siswa paling aktif berdasarkan total XP kontribusi di forum.</p>
      </div>

      @if($myRank !== null)
        <div class="bg-white/10 backdrop-blur-sm px-5 py-3 rounded-xl border border-white/20 text-center shrink-0">
          <p class="text-xs text-blue-200">Peringkat Anda</p>
          <p class="text-2xl font-bold text-amber-300">#{{ $myRank }}</p>
          <p class="text-xs text-blue-100">{{ number_format($me->points) }} XP</p>
        </div>
      @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      @if($leaders->isEmpty())
        <div class="p-12 text-center text-gray-500">
          <p class="text-3xl mb-2">🏆</p>
          <p class="font-semibold text-gray-900">Belum ada data peringkat siswa</p>
          <p class="text-sm mt-1">Mulai berdiskusi untuk mengumpulkan XP dan masuk ke papan peringkat!</p>
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
              <tr>
                <th class="px-5 py-3 w-20">Peringkat</th>
                <th class="px-5 py-3">Siswa</th>
                <th class="px-5 py-3">Level</th>
                <th class="px-5 py-3 text-right">Total Poin</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @foreach($leaders as $index => $leader)
                @php
                  $rank = $index + 1;
                  $isMe = $me && $me->id === $leader->id;
                  $medal = match($rank) {
                      1 => '🥇',
                      2 => '🥈',
                      3 => '🥉',
                      default => '#' . $rank,
                  };
                @endphp
                <tr class="{{ $isMe ? 'bg-blue-50/80 font-semibold' : 'hover:bg-gray-50' }} transition">
                  <td class="px-5 py-3.5 text-base font-bold text-brand-navy">{{ $medal }}</td>
                  <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 rounded-full bg-blue-100 text-brand-navy font-bold text-xs flex items-center justify-center uppercase">
                        {{ strtoupper(substr($leader->name, 0, 2)) }}
                      </div>
                      <div>
                        <p class="text-gray-900 font-semibold">
                          {{ $leader->name }}
                          @if($isMe)
                            <span class="ml-1.5 text-[10px] bg-amber-100 text-amber-800 px-2 py-0.5 rounded-full font-bold">Anda</span>
                          @endif
                        </p>
                        <p class="text-xs text-gray-500">{{ '@' . $leader->username }}</p>
                      </div>
                    </div>
                  </td>
                  <td class="px-5 py-3.5">
                    <x-level-badge :level="$leader->level" />
                  </td>
                  <td class="px-5 py-3.5 text-right font-bold text-brand-navy">
                    {{ number_format($leader->points) }} XP
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
@endsection
