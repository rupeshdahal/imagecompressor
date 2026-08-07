@extends('layouts.admin')

@section('title', 'Admin Dashboard – CompresslyPro')
@section('header-title', 'Dashboard')

@section('content')
<div class="animate-slide-up">

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @php
            $totalReports = \App\Models\CompressionReport::count();
            $totalOriginal = \App\Models\CompressionReport::sum('original_size');
            $totalCompressed = \App\Models\CompressionReport::sum('compressed_size');
            $totalSaved = $totalOriginal - $totalCompressed;
            $avgReduction = \App\Models\CompressionReport::avg('reduction_percent') ?? 0;
        @endphp

        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Operations</span>
                <span class="p-2 bg-brand-50 dark:bg-brand-900/30 text-brand-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">{{ number_format($totalReports) }}</p>
            <p class="text-xs text-gray-500 mt-1">Processed images &amp; PDFs</p>
        </div>

        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Bandwidth Saved</span>
                <span class="p-2 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">
                @if($totalSaved >= 1073741824)
                    {{ number_format($totalSaved / 1073741824, 2) }} GB
                @else
                    {{ number_format($totalSaved / 1048576, 2) }} MB
                @endif
            </p>
            <p class="text-xs text-emerald-600 font-semibold mt-1">Total network size reduction</p>
        </div>

        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Average Reduction</span>
                <span class="p-2 bg-purple-50 dark:bg-purple-900/30 text-purple-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">{{ number_format($avgReduction, 1) }}%</p>
            <p class="text-xs text-purple-600 font-semibold mt-1">Efficiency ratio</p>
        </div>

        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Blog Articles</span>
                <span class="p-2 bg-amber-50 dark:bg-amber-900/30 text-amber-600 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">{{ \App\Models\Post::count() }}</p>
            <a href="{{ route('admin.blogs.index') }}" class="text-xs text-brand-600 hover:underline font-semibold mt-1 inline-block">Manage posts &rarr;</a>
        </div>
    </div>

    {{-- Quick Action Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-gradient-to-br from-brand-600 to-indigo-800 rounded-2xl p-6 text-white shadow-lg flex flex-col justify-between">
            <div>
                <span class="inline-block bg-white/20 text-white font-extrabold text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full mb-3">Management Module</span>
                <h3 class="text-xl font-bold mb-2">Dynamic Blog Posts</h3>
                <p class="text-indigo-100 text-sm mb-4">Create, edit, publish and optimize articles directly from your admin control center.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.blogs.index') }}" class="bg-white text-brand-900 font-bold px-4 py-2 rounded-xl text-xs hover:bg-gray-100 transition-all">All Posts</a>
                <a href="{{ route('admin.blogs.create') }}" class="bg-brand-500/40 border border-white/30 text-white font-bold px-4 py-2 rounded-xl text-xs hover:bg-brand-500/60 transition-all">+ New Post</a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 flex flex-col justify-between shadow-sm">
            <div>
                <span class="inline-block bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-extrabold text-[10px] uppercase tracking-wider px-2.5 py-1 rounded-full mb-3">Analytics &amp; CSV</span>
                <h3 class="text-xl font-bold mb-2">Compression Reports</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-4">Inspect operation logs, user locations, format metrics, and export data as CSV.</p>
            </div>
            <div>
                <a href="{{ route('reports') }}" class="inline-flex items-center gap-2 bg-gray-900 dark:bg-gray-800 hover:bg-gray-800 text-white font-bold px-4 py-2 rounded-xl text-xs transition-all">
                    View Reports &rarr;
                </a>
            </div>
        </div>
    </div>

    {{-- System Status --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm">
        <h3 class="text-lg font-bold mb-4">System Overview</h3>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-xs text-gray-500">Framework</p>
                <p class="font-bold text-gray-900 dark:text-gray-100">Laravel {{ app()->version() }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">PHP Version</p>
                <p class="font-bold text-gray-900 dark:text-gray-100">PHP {{ PHP_VERSION }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Database</p>
                <p class="font-bold text-gray-900 dark:text-gray-100">SQLite</p>
            </div>
            <div>
                <p class="text-xs text-gray-500">Image Processor</p>
                <p class="font-bold text-emerald-600">Intervention Image v3</p>
            </div>
        </div>
    </div>

</div>
@endsection
