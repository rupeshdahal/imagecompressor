@props([
    'src' => null,
    'alt' => null,
    'fallback' => null,
    'size' => 'default',
])

@php
$sizes = [
    'sm' => 'w-8 h-8 text-xs',
    'default' => 'w-10 h-10 text-sm',
    'lg' => 'w-12 h-12 text-base',
    'xl' => 'w-16 h-16 text-xl',
];
@endphp

<div class="inline-flex items-center justify-center rounded-full overflow-hidden shrink-0 {{ $sizes[$size] ?? $sizes['default'] }} {{ $attributes->merge(['class' => '']) }}">
    @if($src)
    <img src="{{ $src }}" alt="{{ $alt ?? '' }}" class="w-full h-full object-cover">
    @else
    <div class="w-full h-full flex items-center justify-center bg-brand-100 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 font-bold">
        {{ $fallback ?? 'A' }}
    </div>
    @endif
</div>
