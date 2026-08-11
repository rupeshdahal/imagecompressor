@props([
    'active' => null,
    'model' => null,
])

<div class="flex flex-wrap gap-1 border-b pb-2" style="border-color: rgb(var(--border));">
    {{ $slot }}
</div>
