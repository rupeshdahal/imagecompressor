@extends('layouts.admin')

@section('title', 'Manage Blog Posts – CompresslyPro Admin')
@section('header-title', 'Blog Posts')

@section('content')
{{-- Header Row --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-8">
    <div>
        <h2 class="text-2xl font-extrabold tracking-tight">Blog Post Management</h2>
        <p class="text-gray-500 dark:text-gray-400 text-sm">Create, edit, publish and manage site articles.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="inline-flex items-center gap-2 bg-brand-600 hover:bg-brand-500 text-white font-bold px-5 py-2.5 rounded-xl shadow-lg shadow-brand-500/25 transition-all text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
        Create New Post
    </a>
</div>

@if(session('success'))
<div class="mb-6 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl text-sm font-semibold">
    {{ session('success') }}
</div>
@endif

{{-- Search Bar --}}
<div class="mb-6">
    <form action="{{ route('admin.blogs.index') }}" method="GET" class="flex gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search posts by title or slug..."
               class="flex-1 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
        <button type="submit" class="bg-gray-900 dark:bg-gray-800 hover:bg-gray-800 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-all">
            Search
        </button>
    </form>
</div>

{{-- Posts Table --}}
<div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-800/50 text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                    <th class="py-4 px-6">Title</th>
                    <th class="py-4 px-6">Slug</th>
                    <th class="py-4 px-6">Status</th>
                    <th class="py-4 px-6">Date</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-sm">
                @forelse($posts as $post)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/30 transition-colors">
                    <td class="py-4 px-6 font-bold text-gray-900 dark:text-gray-100">
                        {{ $post->title }}
                    </td>
                    <td class="py-4 px-6 font-mono text-xs text-gray-500 dark:text-gray-400">
                        /blog/{{ $post->slug }}
                    </td>
                    <td class="py-4 px-6">
                        @if($post->is_published)
                            <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                ● Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 text-xs font-bold px-2.5 py-1 rounded-full">
                                Draft
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-xs text-gray-500">
                        {{ $post->created_at ? $post->created_at->format('M d, Y') : '—' }}
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        <form action="{{ route('admin.blogs.toggle', $post->id) }}" method="POST" class="inline-block">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                                {{ $post->is_published ? 'Unpublish' : 'Publish' }}
                            </button>
                        </form>
                        <a href="{{ route('admin.blogs.edit', $post->id) }}" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                            Edit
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
                    <td colspan="5" class="py-8 px-6 text-center text-gray-500">No blog posts found.</td>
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
