@extends('layouts.admin')

@section('title', 'Manage Blog Articles – CompresslyPro Admin')
@section('header-title', 'Blog Management Studio')

@section('content')
{{-- Top Header Row --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-gray-100">Article Management Studio</h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">Organize SEO guides, taxonomy categories, topic tags, and draft statuses.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-brand-500/25 transition-all text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        + Create New Article
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl text-sm font-semibold flex items-center justify-between">
    <span>{{ session('success') }}</span>
</div>
@endif

{{-- Filters & Search Bar --}}
<div class="mb-6 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-4 shadow-sm">
    <form action="{{ route('admin.blogs.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search articles by title, slug, or content..."
               class="flex-1 bg-gray-50 dark:bg-gray-800/80 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500">
        
        <select name="category" class="bg-gray-50 dark:bg-gray-800/80 border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="">All Categories</option>
            <option value="SEO" {{ ($category ?? '') === 'SEO' ? 'selected' : '' }}>SEO &amp; Ranking</option>
            <option value="Image Optimization" {{ ($category ?? '') === 'Image Optimization' ? 'selected' : '' }}>Image Optimization</option>
            <option value="Format Guides" {{ ($category ?? '') === 'Format Guides' ? 'selected' : '' }}>Format Guides</option>
            <option value="Design Workflow" {{ ($category ?? '') === 'Design Workflow' ? 'selected' : '' }}>Design Workflow</option>
            <option value="Web Performance" {{ ($category ?? '') === 'Web Performance' ? 'selected' : '' }}>Web Performance</option>
        </select>

        <select name="status" class="bg-gray-50 dark:bg-gray-800/80 border border-gray-200 dark:border-gray-700 rounded-xl px-3 py-2.5 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-brand-500">
            <option value="">All Statuses</option>
            <option value="published" {{ ($status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ ($status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="scheduled" {{ ($status ?? '') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
        </select>

        <button type="submit" class="bg-gray-900 dark:bg-gray-800 hover:bg-gray-800 text-white font-semibold px-5 py-2.5 rounded-xl text-xs transition-all">
            Filter Results
        </button>
    </form>
</div>

{{-- Articles Table --}}
<div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <th class="py-4 px-6">Article Info</th>
                    <th class="py-4 px-6">Taxonomy</th>
                    <th class="py-4 px-6">Author &amp; Read Time</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                @forelse($posts as $post)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                    <td class="py-4 px-6 max-w-xs">
                        <p class="font-bold text-gray-900 dark:text-gray-100 line-clamp-1">{{ $post->title }}</p>
                        <p class="font-mono text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">/blog/{{ $post->slug }}</p>
                    </td>

                    <td class="py-4 px-6">
                        <span class="inline-block bg-brand-50 dark:bg-brand-900/30 text-brand-700 dark:text-brand-300 text-xs font-bold px-2.5 py-0.5 rounded-md mb-1">
                            {{ $post->category ?? 'General' }}
                        </span>
                        <div class="flex flex-wrap gap-1">
                            @foreach($post->topics_array as $topic)
                            <span class="text-[10px] font-semibold text-gray-500 dark:text-gray-400">#{{ $topic }}</span>
                            @endforeach
                        </div>
                    </td>

                    <td class="py-4 px-6 text-xs">
                        <p class="font-semibold text-gray-900 dark:text-gray-100">{{ $post->author_name ?? 'Admin Team' }}</p>
                        <p class="text-gray-400 text-[11px]">{{ $post->author_role ?? 'SEO Specialist' }} &bull; ~{{ $post->reading_time ?? 3 }} min read</p>
                    </td>

                    <td class="py-4 px-6">
                        @if($post->status === 'published' || $post->is_published)
                            <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                ● Published
                            </span>
                        @elseif($post->status === 'scheduled')
                            <span class="inline-flex items-center gap-1 bg-indigo-100 dark:bg-indigo-900/40 text-indigo-800 dark:text-indigo-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                🕒 Scheduled
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                Draft
                            </span>
                        @endif
                    </td>

                    <td class="py-4 px-6 text-right space-x-2">
                        <form action="{{ route('admin.blogs.toggle', $post->id) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                {{ $post->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <a href="{{ route('admin.blogs.edit', $post->id) }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline">
                            Edit Studio
                        </a>
                        <a href="/blog/{{ $post->slug }}" target="_blank" class="text-xs font-semibold text-gray-500 hover:underline">
                            View
                        </a>
                        <form action="{{ route('admin.blogs.destroy', $post->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 dark:text-red-400 hover:underline">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-8 px-6 text-center text-gray-500">No blog articles match your filters.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
    <div class="p-4 border-t border-gray-200 dark:border-gray-800">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection
