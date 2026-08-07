@props([
    'variant' => 'default',
])

@php
$baseClasses = 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2';

$variants = [
    'default'     => 'bg-slate-900 text-slate-50 hover:bg-slate-900/80 dark:bg-slate-50 dark:text-slate-900',
    'secondary'   => 'bg-slate-100 text-slate-900 hover:bg-slate-100/80 dark:bg-slate-800 dark:text-slate-100',
    'destructive' => 'bg-red-500 text-slate-50 hover:bg-red-500/80',
    'outline'     => 'text-slate-950 border border-slate-200 dark:border-slate-800 dark:text-slate-50',
    'success'     => 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300',
    'warning'     => 'bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300',
    'info'        => 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300',
    'brand'       => 'bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['default']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
