@props(['label', 'value', 'icon' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-gray-200 p-4 shadow-sm flex items-center justify-between']) }}>
  <div>
    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">{{ $label }}</p>
    <p class="text-2xl font-bold text-brand-navy mt-1">{{ $value }}</p>
  </div>
  @if($icon)
    <div class="w-10 h-10 rounded-lg bg-blue-50 text-brand-navy flex items-center justify-center text-xl">
      {{ $icon }}
    </div>
  @endif
</div>
