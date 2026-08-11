@props([
    'name' => null,
    'value' => null,
    'id' => null,
])

@php
$switchId = $id ?? 'switch-' . uniqid();
@endphp

<label class="relative inline-flex items-center cursor-pointer" for="{{ $switchId }}">
    <input type="checkbox" name="{{ $name }}" value="{{ $value ?? '1' }}" id="{{ $switchId }}"
           class="peer sr-only"
           {{ $attributes->merge([]) }}>
    <div class="w-11 h-6 bg-slate-200 dark:bg-slate-700 rounded-full peer peer-checked:bg-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-ring peer-focus-visible:ring-offset-2 transition-all after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
    @isset($slot)
    <span class="ml-2 text-sm font-medium text-slate-700 dark:text-slate-300">{{ $slot }}</span>
    @endisset
</label>
