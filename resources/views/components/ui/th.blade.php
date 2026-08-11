@props(['class' => '', 'header' => false])

@php
$baseClass = $header
    ? 'py-3.5 px-4 text-xs font-bold uppercase tracking-wider'
    : 'py-3.5 px-4';
@endphp

<th {{ $attributes->merge(['class' => $baseClass]) }}>
    {{ $slot }}
</th>
