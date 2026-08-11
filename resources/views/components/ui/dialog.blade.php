@props([
    'show' => false,
    'maxWidth' => 'md',
])

@php
$maxWidths = [
    'sm' => 'max-w-sm',
    'md' => 'max-w-md',
    'lg' => 'max-w-lg',
    'xl' => 'max-w-xl',
    '2xl' => 'max-w-2xl',
];
@endphp

<div x-show="{{ $show ? 'true' : 'show' }}" x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
     x-transition.opacity
     @keydown.escape.window="{{ $show ? '' : 'show = false' }}">
    <div class="w-full {{ $maxWidths[$maxWidth] ?? $maxWidths['md'] }} rounded-xl shadow-2xl border animate-scale-in"
         style="background-color: rgb(var(--card)); border-color: rgb(var(--border));"
         @click.outside="{{ $show ? '' : 'show = false' }}">
        {{ $slot }}
    </div>
</div>
