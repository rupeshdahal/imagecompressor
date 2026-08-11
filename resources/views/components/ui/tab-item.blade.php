@props([
    'active' => false,
    'value' => null,
])

<button type="button"
        {{ $attributes->merge([
            'class' => 'inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-all ' . ($active ? 'bg-brand-600 text-white shadow-md' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border'),
            'style' => $active ? '' : 'border-color: rgb(var(--border));',
        ]) }}>
    {{ $slot }}
</button>
