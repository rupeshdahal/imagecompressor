@extends('layouts.admin')

@section('title', 'Categories – CompresslyPro Admin')
@section('header-title', 'Categories')

@section('content')
<div x-data="{
        showModal: false,
        editMode: false,
        editId: null,
        name: '',
        slug: '',
        description: '',
        badgeColor: '#4f46e5',
        imageUrl: '',
        get formUrl() {
            return this.editMode ? ('/admin/categories/' + this.editId) : '{{ route('admin.categories.store') }}';
        }
     }"
     class="animate-slide-up space-y-6">

    @if(session('success'))
    <x-ui.alert variant="success" icon='<svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'>
        {{ session('success') }}
    </x-ui.alert>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Category Management</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Organize blog post categories with color-coded badges and custom banners.</p>
        </div>
        <button type="button" x-on:click="showModal = true; editMode = false; name = ''; slug = ''; description = ''; badgeColor = '#4f46e5'; imageUrl = ''"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-4 py-2.5 rounded-lg shadow-lg shadow-brand-500/25 transition-all text-sm active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Category
        </button>
    </div>

    {{-- Categories Table --}}
    <x-ui.card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b" style="border-color: rgb(var(--border)); background-color: rgb(var(--muted) / 0.5);">
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Thumbnail</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Name</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Badge</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 hidden md:table-cell">Slug</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 hidden lg:table-cell">Description</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: rgb(var(--border));">
                    @forelse($categories as $category)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3.5 px-4">
                            @if($category->image_url)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 dark:border-slate-800">
                            @else
                            <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-xs font-bold text-slate-400">
                                📁
                            </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-slate-900 dark:text-slate-100">{{ $category->name }}</p>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                  style="background-color: {{ $category->color ?? '#4f46e5' }}20; color: {{ $category->color ?? '#4f46e5' }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $category->color ?? '#4f46e5' }};"></span>
                                {{ $category->name }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 hidden md:table-cell">
                            <code class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $category->slug }}</code>
                        </td>
                        <td class="py-3.5 px-4 hidden lg:table-cell">
                            <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-1">{{ $category->description ?? '—' }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button type="button" x-on:click="editMode = true; showModal = true; editId = {{ $category->id }}; name = {{ json_encode($category->name) }}; slug = {{ json_encode($category->slug) }}; description = {{ json_encode($category->description ?? '') }}; badgeColor = {{ json_encode($category->color ?? '#4f46e5') }}; imageUrl = {{ json_encode($category->image_url ?? '') }}"
                                        class="p-1.5 rounded-md text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-900/20 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this category?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-md text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors" title="Delete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 px-6 text-center">
                            <div class="inline-flex flex-col items-center gap-3">
                                <div class="p-3 rounded-full bg-slate-100 dark:bg-slate-800">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12.75M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                </div>
                                <p class="text-slate-500 dark:text-slate-400 text-sm">No categories yet.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.card>

    {{-- Modal Dialog --}}
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-transition.opacity
         @keydown.escape.window="showModal = false"
         @click.self="showModal = false">
        <div class="w-full max-w-md rounded-xl shadow-2xl border animate-scale-in"
             style="background-color: rgb(var(--card)); border-color: rgb(var(--border));">
            <div class="p-6 border-b" style="border-color: rgb(var(--border));">
                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100" x-text="editMode ? 'Edit Category' : 'New Category'"></h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configure category details, badge color, and banner image.</p>
            </div>
            <form :action="formUrl" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <x-ui.label class="block mb-2">Name</x-ui.label>
                    <x-ui.input type="text" name="name" x-model="name" placeholder="SEO & Ranking" required />
                </div>
                <div>
                    <x-ui.label class="block mb-2">Slug</x-ui.label>
                    <x-ui.input type="text" name="slug" x-model="slug" placeholder="seo-ranking" class="font-mono text-xs" required />
                </div>
                <div>
                    <x-ui.label class="block mb-2">Banner Image URL</x-ui.label>
                    <div class="flex items-center gap-2">
                        <x-ui.input type="text" name="image_url" x-model="imageUrl" placeholder="https://... or select media" class="font-mono text-xs flex-1" />
                        <button type="button" x-on:click="$dispatch('open-media-picker', { folder: 'category-thumbnails', callback: (asset) => { imageUrl = asset.url; } })"
                                class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            🖼️ Media
                        </button>
                    </div>
                    <template x-if="imageUrl">
                        <div class="mt-3 relative group">
                            <img :src="imageUrl" alt="Banner preview" class="w-full h-32 rounded-xl object-cover border border-slate-200 dark:border-slate-800">
                            <button type="button" x-on:click="imageUrl = ''" class="absolute top-2 right-2 p-1.5 rounded-lg bg-red-500/90 text-white opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600" title="Remove image">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
                <div>
                    <x-ui.label class="block mb-2">Badge Color</x-ui.label>
                    <div class="flex items-center gap-2">
                        <input type="color" name="color" x-model="badgeColor" class="w-10 h-10 rounded-lg border cursor-pointer" style="border-color: rgb(var(--border));">
                        <x-ui.input type="text" x-model="badgeColor" class="font-mono text-xs flex-1" />
                    </div>
                </div>
                <div>
                    <x-ui.label class="block mb-2">Description</x-ui.label>
                    <x-ui.textarea name="description" x-model="description" rows="2" placeholder="Optional description..."></x-ui.textarea>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" x-on:click="showModal = false" class="px-4 py-2 rounded-lg text-sm font-medium border transition-all hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300" style="border-color: rgb(var(--border));">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium bg-brand-600 hover:bg-brand-500 text-white transition-all active:scale-[0.98]">
                        <span x-text="editMode ? 'Update' : 'Create'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Reusable Media Picker Component --}}
    <x-media-picker />

</div>
@endsection
