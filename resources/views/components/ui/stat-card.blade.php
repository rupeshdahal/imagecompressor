@props([
    'label' => null,
    'value' => null,
    'icon' => null,
    'color' => 'brand',
    'href' => null,
])

@php
$colorClasses = [
    'brand'   => 'bg-brand-50 dark:bg-brand-900/30 text-brand-600 dark:text-brand-400',
    'emerald' => 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400',
    'purple'  => 'bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400',
    'amber'   => 'bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400',
    'blue'    => 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400',
    'red'     => 'bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400',
];
@endphp

<div class="rounded-xl border p-5 shadow-sm transition-all hover:shadow-md"
     style="border-color: rgb(var(--border)); background-color: rgb(var(--card));">
    <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-bold uppercase tracking-wider" style="color: rgb(var(--muted-foreground));">{{ $label }}</span>
        @isset($icon)
        <span class="p-2 rounded-lg {{ $colorClasses[$color] ?? $colorClasses['brand'] }}">
            {{ $icon }}
        </span>
        @endisset
    </div>
    <p class="text-2xl font-extrabold text-slate-900 dark:text-slate-100">{{ $value }}</p>
    @isset($slot)
    <div class="mt-1">{{ $slot }}</div>
    @endisset
</div>
