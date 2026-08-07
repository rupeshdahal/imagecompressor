@props([
    'orientation' => 'horizontal',
])

@php
$classes = $orientation === 'horizontal'
    ? 'h-px w-full'
    : 'h-full w-px';
@endphp

<div class="{{ $classes }} shrink-0" style="background-color: rgb(var(--border));" {{ $attributes->merge([]) }}></div>
