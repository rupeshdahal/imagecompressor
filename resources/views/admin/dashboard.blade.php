@extends('layouts.admin')

@section('title', 'Admin Dashboard – CompresslyPro')
@section('header-title', 'Dashboard')

@section('content')
<div class="animate-slide-up space-y-6">

    @php
        $totalReports = \App\Models\CompressionReport::count();
        $totalOriginal = \App\Models\CompressionReport::sum('original_size');
        $totalCompressed = \App\Models\CompressionReport::sum('compressed_size');
        $totalSaved = $totalOriginal - $totalCompressed;
        $avgReduction = \App\Models\CompressionReport::avg('reduction_percent') ?? 0;
        $totalPosts = \App\Models\Post::count();
        $publishedPosts = \App\Models\Post::where('is_published', true)->count();
        $draftPosts = \App\Models\Post::where('status', 'draft')->count();
    @endphp

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.stat-card label="Total Operations" value="{{ number_format($totalReports) }}"
            color="brand"
            icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>'>
            <p class="text-xs text-slate-500 dark:text-slate-400">Processed images &amp; PDFs</p>
        </x-ui.stat-card>

        <x-ui.stat-card label="Bandwidth Saved" value="{{ $totalSaved >= 1073741824 ? number_format($totalSaved / 1073741824, 2) . ' GB' : number_format($totalSaved / 1048576, 2) . ' MB' }}"
            color="emerald"
            icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>'>
            <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold">Total network size reduction</p>
        </x-ui.stat-card>

        <x-ui.stat-card label="Average Reduction" value="{{ number_format($avgReduction, 1) }}%"
            color="purple"
            icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>'>
            <p class="text-xs text-purple-600 dark:text-purple-400 font-semibold">Efficiency ratio</p>
        </x-ui.stat-card>

        <x-ui.stat-card label="Blog Articles" value="{{ number_format($totalPosts) }}"
            color="amber"
            icon='<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>'>
            <a href="{{ route('admin.blogs.index') }}" class="text-xs text-brand-600 dark:text-brand-400 hover:underline font-semibold">Manage posts &rarr;</a>
        </x-ui.stat-card>
    </div>

    {{-- Blog Stats Sub-Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-ui.card class="p-4 flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Published</p>
                <p class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $publishedPosts }}</p>
            </div>
        </x-ui.card>

        <x-ui.card class="p-4 flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Drafts</p>
                <p class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ $draftPosts }}</p>
            </div>
        </x-ui.card>

        <x-ui.card class="p-4 flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Categories</p>
                <p class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ \App\Models\Category::count() }}</p>
            </div>
        </x-ui.card>

        <x-ui.card class="p-4 flex items-center gap-3">
            <div class="p-2.5 rounded-lg bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Topic Tags</p>
                <p class="text-lg font-bold text-slate-900 dark:text-slate-100">{{ \App\Models\Topic::count() }}</p>
            </div>
        </x-ui.card>
    </div>

    {{-- Quick Action Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="rounded-xl p-6 text-white shadow-lg flex flex-col justify-between bg-gradient-to-br from-brand-600 to-indigo-800">
            <div>
                <span class="inline-block bg-white/20 text-white font-extrabold text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full mb-3">Management Module</span>
                <h3 class="text-xl font-bold mb-2">Dynamic Blog Posts</h3>
                <p class="text-indigo-100 text-sm mb-4">Create, edit, publish and optimize articles directly from your admin control center.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.blogs.index') }}" class="bg-white text-brand-900 font-bold px-4 py-2 rounded-lg text-xs hover:bg-slate-100 transition-all">All Posts</a>
                <a href="{{ route('admin.blogs.create') }}" class="bg-brand-500/40 border border-white/30 text-white font-bold px-4 py-2 rounded-lg text-xs hover:bg-brand-500/60 transition-all">+ New Post</a>
            </div>
        </div>

        <x-ui.card class="p-6 flex flex-col justify-between">
            <div>
                <span class="inline-block bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-extrabold text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full mb-3">Analytics &amp; CSV</span>
                <h3 class="text-xl font-bold mb-2 text-slate-900 dark:text-slate-100">Compression Reports</h3>
                <p class="text-slate-500 dark:text-slate-400 text-sm mb-4">Inspect operation logs, user locations, format metrics, and export data as CSV.</p>
            </div>
            <div>
                <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 bg-slate-900 dark:bg-slate-800 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-lg text-xs transition-all">
                    View Reports &rarr;
                </a>
            </div>
        </x-ui.card>
    </div>

    {{-- System Status --}}
    <x-ui.card class="p-6">
        <h3 class="text-lg font-bold mb-4 text-slate-900 dark:text-slate-100">System Overview</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Framework</p>
                <p class="font-bold text-slate-900 dark:text-slate-100">Laravel {{ app()->version() }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">PHP Version</p>
                <p class="font-bold text-slate-900 dark:text-slate-100">PHP {{ PHP_VERSION }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Database</p>
                <p class="font-bold text-slate-900 dark:text-slate-100">SQLite</p>
            </div>
            <div>
                <p class="text-xs text-slate-500 dark:text-slate-400">Image Processor</p>
                <p class="font-bold text-emerald-600">Intervention Image v3</p>
            </div>
        </div>
    </x-ui.card>

</div>
@endsection
