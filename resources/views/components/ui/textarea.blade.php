@props([
    'disabled' => false,
])

<textarea {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge([
    'class' => 'flex w-full rounded-lg border bg-transparent p-3.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-1 disabled:cursor-not-allowed disabled:opacity-50 transition-all'
]) }}
        style="border-color: rgb(var(--border));">{{ $slot }}</textarea>
