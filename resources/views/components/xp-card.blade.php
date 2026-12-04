@props(['user'])

@php
  $level = $user->level;
  $points = $user->points ?? 0;
  $next = $user->nextLevelPoints();
  $percent = $user->levelProgressPercent();
@endphp

<div {{ $attributes->merge(['class' => 'bg-gradient-to-br from-blue-900 to-indigo-900 rounded-lg p-4 text-white shadow-sm space-y-2.5']) }}>
  <div class="flex items-center justify-between">
    <div class="flex items-center gap-2.5">
      <span class="text-xl">🏆</span>
      <div>
        <p class="text-xs text-blue-200">Poin Keaktifan</p>
        <p class="text-base font-bold text-amber-300">{{ number_format($points) }} XP (Level {{ $level }})</p>
      </div>
    </div>
  </div>

  <div class="w-full bg-blue-950/60 h-2 rounded-full overflow-hidden">
    <div class="bg-amber-400 h-full rounded-full transition-all duration-500" style="width: {{ $percent }}%;"></div>
  </div>

  <p class="text-[11px] text-blue-100 leading-tight">
    @if($next === null)
      Level maksimum
    @else
      {{ number_format($points) }} dari {{ number_format($next) }} XP ke Level {{ $level + 1 }}
    @endif
  </p>
</div>
