@props([
    'variant' => 'default',
    'size' => 'default',
    'type' => 'button',
])

@php
$baseClasses = 'inline-flex items-center justify-center font-medium transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-950 focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 dark:focus-visible:ring-slate-300';

$variants = [
    'default'     => 'bg-slate-900 text-slate-50 hover:bg-slate-800 dark:bg-slate-50 dark:text-slate-900 dark:hover:bg-slate-200 shadow-sm',
    'secondary'   => 'bg-slate-100 text-slate-900 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-50 dark:hover:bg-slate-700',
    'destructive' => 'bg-red-600 text-white hover:bg-red-500 shadow-sm',
    'outline'     => 'border border-slate-200 bg-white text-slate-900 hover:bg-slate-100 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800 shadow-sm',
    'ghost'       => 'hover:bg-slate-100 text-slate-700 dark:text-slate-300 dark:hover:bg-slate-800',
    'brand'       => 'bg-brand-600 text-white hover:bg-brand-500 shadow-lg shadow-brand-500/25',
];

$sizes = [
    'default' => 'h-10 px-4 py-2 text-xs rounded-xl',
    'sm'      => 'h-8 px-3 text-xs rounded-lg',
    'lg'      => 'h-12 px-6 text-sm rounded-xl',
    'icon'    => 'h-9 w-9 p-2 rounded-lg',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['default']) . ' ' . ($sizes[$size] ?? $sizes['default']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
