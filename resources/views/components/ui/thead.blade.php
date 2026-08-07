@props(['class' => ''])

<thead {{ $attributes->merge(['class' => '']) }}>
    {{ $slot }}
</thead>
