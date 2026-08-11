@props([
    'variant' => 'default',
])

@php
$baseClasses = 'relative w-full rounded-lg border p-4 text-sm transition-all';

$variants = [
    'default'     => 'bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100',
    'destructive' => 'bg-red-50 dark:bg-red-900/20 text-red-900 dark:text-red-100',
    'success'     => 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-900 dark:text-emerald-100',
    'warning'     => 'bg-amber-50 dark:bg-amber-900/20 text-amber-900 dark:text-amber-100',
    'info'        => 'bg-blue-50 dark:bg-blue-900/20 text-blue-900 dark:text-blue-100',
];

$borderColors = [
    'default'     => 'rgb(var(--border))',
    'destructive' => 'rgb(239 68 68 / 0.3)',
    'success'     => 'rgb(16 185 129 / 0.3)',
    'warning'     => 'rgb(245 158 11 / 0.3)',
    'info'        => 'rgb(59 130 246 / 0.3)',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['default']);
$borderStyle = 'border-color: ' . ($borderColors[$variant] ?? $borderColors['default']) . ';';
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} style="{{ $borderStyle }}">
    @isset($title)
    <div class="flex items-start gap-3">
        <div class="flex-1">
            <p class="font-semibold mb-0.5">{{ $title }}</p>
            <div class="text-sm opacity-90">{{ $slot }}</div>
        </div>
        @isset($icon)
        <div class="shrink-0">{{ $icon }}</div>
        @endisset
    </div>
    @else
    <div class="flex items-start gap-3">
        @isset($icon)
        <div class="shrink-0">{{ $icon }}</div>
        @endisset
        <div class="flex-1">{{ $slot }}</div>
    </div>
    @endisset
</div>
