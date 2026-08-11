<div {{ $attributes->merge(['class' => 'rounded-xl border text-card-foreground shadow-sm transition-all']) }}
     style="border-color: rgb(var(--border)); background-color: rgb(var(--card)); color: rgb(var(--card-foreground));">
    {{ $slot }}
</div>
