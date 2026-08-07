@props([
    'disabled' => false,
])

<input {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge([
    'class' => 'flex h-10 w-full rounded-xl border border-slate-200 bg-gray-50 dark:bg-slate-800/80 px-3.5 py-2 text-xs font-semibold text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 transition-all'
]) }}>
