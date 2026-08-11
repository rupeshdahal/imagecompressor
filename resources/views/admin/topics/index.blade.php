@extends('layouts.admin')

@section('title', 'Topic Tags – CompresslyPro Admin')
@section('header-title', 'Topic Tags')

@section('content')
<div x-data="{
        showModal: false,
        editMode: false,
        editId: null,
        name: '',
        slug: '',
        description: '',
        iconUrl: '',
        get formUrl() {
            return this.editMode ? ('/admin/topics/' + this.editId) : '{{ route('admin.topics.store') }}';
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
            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Topic Tag Management</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Tag blog posts with searchable topic keywords and custom icons.</p>
        </div>
        <button type="button" x-on:click="showModal = true; editMode = false; name = ''; slug = ''; description = ''; iconUrl = ''"
                class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-4 py-2.5 rounded-lg shadow-lg shadow-brand-500/25 transition-all text-sm active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            Add Topic Tag
        </button>
    </div>

    {{-- Topics Table --}}
    <x-ui.card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b" style="border-color: rgb(var(--border)); background-color: rgb(var(--muted) / 0.5);">
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Icon</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Name</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 hidden md:table-cell">Slug</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 hidden lg:table-cell">Description</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: rgb(var(--border));">
                    @forelse($topics as $topic)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3.5 px-4">
                            @if($topic->icon_url)
                            <img src="{{ $topic->icon_url }}" alt="{{ $topic->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-200 dark:border-slate-800">
                            @else
                            <div class="w-8 h-8 rounded-lg bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center text-xs font-bold">
                                #
                            </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <x-ui.badge variant="brand">#{{ $topic->name }}</x-ui.badge>
                        </td>
                        <td class="py-3.5 px-4 hidden md:table-cell">
                            <code class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $topic->slug }}</code>
                        </td>
                        <td class="py-3.5 px-4 hidden lg:table-cell">
                            <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-1">{{ $topic->description ?? '—' }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1">
                                <button type="button" x-on:click="editMode = true; showModal = true; editId = {{ $topic->id }}; name = {{ json_encode($topic->name) }}; slug = {{ json_encode($topic->slug) }}; description = {{ json_encode($topic->description ?? '') }}; iconUrl = {{ json_encode($topic->icon_url ?? '') }}"
                                        class="p-1.5 rounded-md text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-900/20 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </button>
                                <form action="{{ route('admin.topics.destroy', $topic->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this topic tag?')">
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
                        <td colspan="5" class="py-12 px-6 text-center">
                            <div class="inline-flex flex-col items-center gap-3">
                                <div class="p-3 rounded-full bg-slate-100 dark:bg-slate-800">
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                </div>
                                <p class="text-slate-500 dark:text-slate-400 text-sm">No topic tags yet.</p>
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
                <h3 class="text-lg font-bold text-slate-900 dark:text-slate-100" x-text="editMode ? 'Edit Topic Tag' : 'New Topic Tag'"></h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Configure topic tag details and custom badge icon.</p>
            </div>
            <form :action="formUrl" method="POST" class="p-6 space-y-4">
                @csrf
                <template x-if="editMode">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <x-ui.label class="block mb-2">Name</x-ui.label>
                    <x-ui.input type="text" name="name" x-model="name" placeholder="webp-compression" required />
                </div>
                <div>
                    <x-ui.label class="block mb-2">Slug</x-ui.label>
                    <x-ui.input type="text" name="slug" x-model="slug" placeholder="webp-compression" class="font-mono text-xs" required />
                </div>
                <div>
                    <x-ui.label class="block mb-2">Icon Image URL</x-ui.label>
                    <div class="flex items-center gap-2">
                        <x-ui.input type="text" name="icon_url" x-model="iconUrl" placeholder="https://... or select icon" class="font-mono text-xs flex-1" />
                        <button type="button" x-on:click="$dispatch('open-media-picker', { folder: 'topic-icons', callback: (asset) => { iconUrl = asset.url; } })"
                                class="px-3 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                            🖼️ Media
                        </button>
                    </div>
                    <template x-if="iconUrl">
                        <div class="mt-3 relative group">
                            <img :src="iconUrl" alt="Icon preview" class="w-20 h-20 rounded-xl object-cover border border-slate-200 dark:border-slate-800">
                            <button type="button" x-on:click="iconUrl = ''" class="absolute top-1 right-1 p-1 rounded-lg bg-red-500/90 text-white opacity-0 group-hover:opacity-100 transition-all hover:bg-red-600" title="Remove icon">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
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
