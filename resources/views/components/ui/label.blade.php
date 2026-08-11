@props([
    'for' => null,
])

<label {{ $attributes->merge([
    'class' => 'text-sm font-medium text-slate-700 dark:text-slate-300 leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70'
]) }} {{ $for ? 'for="' . $for . '"' : '' }}>
    {{ $slot }}
</label>
