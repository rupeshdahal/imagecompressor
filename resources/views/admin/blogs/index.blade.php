@extends('layouts.admin')

@section('title', 'Manage Blog Articles – CompresslyPro Admin')
@section('header-title', 'Blog Management')

@section('content')
<div class="animate-slide-up space-y-6">

    {{-- Header Row --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-slate-100">Article Management</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400">Organize SEO guides, taxonomy, and draft statuses.</p>
        </div>
        <a href="{{ route('admin.blogs.create') }}"
           class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-medium px-4 py-2.5 rounded-lg shadow-lg shadow-brand-500/25 transition-all text-sm active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            New Article
        </a>
    </div>

    @if(session('success'))
    <x-ui.alert variant="success" icon='<svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'>
        {{ session('success') }}
    </x-ui.alert>
    @endif

    {{-- Filters & Search Bar --}}
    <x-ui.card class="p-4">
        <form action="{{ route('admin.blogs.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search articles by title or slug..."
                       class="w-full pl-10 pr-3 py-2.5 bg-transparent dark:bg-slate-900 border rounded-lg text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-1 dark:focus:ring-offset-slate-900 transition-all"
                       style="border-color: rgb(var(--border));">
            </div>

            <select name="category" class="px-3 py-2.5 bg-transparent dark:bg-slate-900 border rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-1 dark:focus:ring-offset-slate-900 transition-all"
                    style="border-color: rgb(var(--border));">
                <option value="">All Categories</option>
                <option value="SEO" {{ ($category ?? '') === 'SEO' ? 'selected' : '' }}>SEO &amp; Ranking</option>
                <option value="Image Optimization" {{ ($category ?? '') === 'Image Optimization' ? 'selected' : '' }}>Image Optimization</option>
                <option value="Format Guides" {{ ($category ?? '') === 'Format Guides' ? 'selected' : '' }}>Format Guides</option>
                <option value="Design Workflow" {{ ($category ?? '') === 'Design Workflow' ? 'selected' : '' }}>Design Workflow</option>
                <option value="Web Performance" {{ ($category ?? '') === 'Web Performance' ? 'selected' : '' }}>Web Performance</option>
            </select>

            <select name="status" class="px-3 py-2.5 bg-transparent dark:bg-slate-900 border rounded-lg text-sm text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-1 dark:focus:ring-offset-slate-900 transition-all"
                    style="border-color: rgb(var(--border));">
                <option value="">All Statuses</option>
                <option value="published" {{ ($status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ ($status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="scheduled" {{ ($status ?? '') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
            </select>

            <button type="submit" class="bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 dark:hover:bg-slate-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm transition-all active:scale-[0.98] flex items-center gap-2 justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 00-1 1v14a1 1 0 001 1h18a1 1 0 001-1V5a1 1 0 00-1-1H3zm12 6a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Filter
            </button>
        </form>
    </x-ui.card>

    {{-- Articles Table --}}
    <x-ui.card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b" style="border-color: rgb(var(--border)); background-color: rgb(var(--muted) / 0.5);">
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Article</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Taxonomy</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 hidden lg:table-cell">Author</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
                        <th class="py-3.5 px-4 text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="border-color: rgb(var(--border));">
                    @forelse($posts as $post)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="py-3.5 px-4 max-w-xs">
                            <p class="font-semibold text-slate-900 dark:text-slate-100 line-clamp-1">{{ $post->title }}</p>
                            <p class="font-mono text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">/blog/{{ $post->slug }}</p>
                        </td>

                        <td class="py-3.5 px-4">
                            <x-ui.badge variant="brand">{{ $post->category ?? 'General' }}</x-ui.badge>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach($post->topics_array as $topic)
                                <span class="text-[10px] font-semibold text-slate-400 dark:text-slate-500">#{{ $topic }}</span>
                                @endforeach
                            </div>
                        </td>

                        <td class="py-3.5 px-4 hidden lg:table-cell">
                            <p class="font-medium text-slate-900 dark:text-slate-100 text-sm">{{ $post->author_name ?? 'Admin Team' }}</p>
                            <p class="text-slate-400 text-xs">{{ $post->author_role ?? 'SEO Specialist' }} &bull; ~{{ $post->reading_time ?? 3 }} min</p>
                        </td>

                        <td class="py-3.5 px-4">
                            @if($post->status === 'published' || $post->is_published)
                                <x-ui.badge variant="success">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Published
                                </x-ui.badge>
                            @elseif($post->status === 'scheduled')
                                <x-ui.badge variant="info">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Scheduled
                                </x-ui.badge>
                            @else
                                <x-ui.badge variant="warning">Draft</x-ui.badge>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1">
                                <form action="{{ route('admin.blogs.toggle', $post->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-md text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors" title="{{ $post->is_published ? 'Unpublish' : 'Publish' }}">
                                        @if($post->is_published)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                        @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                                        @endif
                                    </button>
                                </form>
                                <a href="{{ route('admin.blogs.edit', $post->id) }}" class="p-1.5 rounded-md text-brand-600 dark:text-brand-400 hover:bg-brand-50 dark:hover:bg-brand-900/20 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                                </a>
                                <a href="/blog/{{ $post->slug }}" target="_blank" class="p-1.5 rounded-md text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" title="View">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </a>
                                <form action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this post?')">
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
                                    <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                                <p class="text-slate-500 dark:text-slate-400 text-sm">No blog articles match your filters.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($posts->hasPages())
        <div class="p-4 border-t" style="border-color: rgb(var(--border));">
            {{ $posts->links() }}
        </div>
        @endif
    </x-ui.card>
</div>
@endsection
