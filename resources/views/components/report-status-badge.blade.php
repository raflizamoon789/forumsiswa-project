@props(['status'])

@php
  $classes = match($status) {
      'pending' => 'bg-amber-100 text-amber-800',
      'reviewed' => 'bg-blue-100 text-blue-800',
      'resolved' => 'bg-emerald-100 text-emerald-800',
      default => 'bg-gray-100 text-gray-700',
  };
@endphp

<span {{ $attributes->merge(['class' => "px-2 py-0.5 text-xs rounded-full font-medium {$classes}"]) }}>
  {{ $status }}
</span>
