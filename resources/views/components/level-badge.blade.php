@props(['level' => 1, 'points' => null])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-brand-navy border border-blue-200']) }}>
  <span>Lv. {{ $level }}</span>
  @if($points !== null)
    <span class="text-amber-600 font-bold">&bull; {{ number_format($points) }} XP</span>
  @endif
</span>
