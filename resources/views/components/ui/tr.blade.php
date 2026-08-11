@props(['class' => ''])

<tr {{ $attributes->merge(['class' => '']) }}>
    {{ $slot }}
</tr>
