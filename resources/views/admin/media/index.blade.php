@extends('layouts.admin')

@section('title', 'Media Library – CompresslyPro Admin')
@section('header-title', 'Media Manager')

@section('content')
<div x-data="mediaManagerPage()" class="space-y-6">

    {{-- Toast Notification --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-900/90 text-emerald-100 border border-emerald-700 text-sm font-semibold flex items-center gap-2">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Header Banner --}}
    <x-ui.card class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 dark:text-slate-100">Enterprise Media Assets</h2>
            <p class="text-xs text-slate-500 mt-1">Manage cover banners, logos, category thumbnails, and blog media assets in one place.</p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs font-mono text-slate-400">{{ $totalCount }} items | {{ number_format($totalSize / 1048576, 2) }} MB total</span>
            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" id="media-page-upload-form">
                @csrf
                <input type="file" name="files[]" id="media-page-file-input" multiple accept="image/*" onchange="document.getElementById('media-page-upload-form').submit()" class="hidden">
                <x-ui.button type="button" variant="brand" onclick="document.getElementById('media-page-file-input').click()">
                    ➕ Upload New Media
                </x-ui.button>
            </form>
        </div>
    </x-ui.card>

    {{-- Main Media Grid & Inspector --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Left 3 Columns: Filters & Assets Grid --}}
        <div class="lg:col-span-3 space-y-4">

            {{-- Filter Bar --}}
            <x-ui.card class="p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <form action="{{ route('admin.media.index') }}" method="GET" class="flex-1 flex items-center gap-3 w-full">
                    <div class="relative flex-1">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search assets by name or alt text..."
                               class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>

                    <select name="format" onchange="this.form.submit()" class="text-xs py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300">
                        <option value="all">All Formats</option>
                        <option value="png" {{ request('format') == 'png' ? 'selected' : '' }}>PNG</option>
                        <option value="webp" {{ request('format') == 'webp' ? 'selected' : '' }}>WebP</option>
                        <option value="jpg" {{ request('format') == 'jpg' ? 'selected' : '' }}>JPG</option>
                        <option value="svg" {{ request('format') == 'svg' ? 'selected' : '' }}>SVG</option>
                    </select>

                    <x-ui.button type="submit" variant="outline" class="h-9 text-xs">Filter</x-ui.button>
                </form>
            </x-ui.card>

            {{-- Assets Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($assets as $asset)
                <x-ui.card class="group relative p-2 overflow-hidden hover:border-brand-500 transition-all cursor-pointer"
                           x-on:click="selectAsset({{ json_encode($asset) }})">
                    <div class="aspect-square rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center relative">
                        <img src="{{ $asset->url }}" alt="{{ $asset->alt_text }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-2 left-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-950/80 text-white backdrop-blur-md">{{ $asset->extension }}</span>
                        </div>
                    </div>
                    <div class="p-2">
                        <p class="text-xs font-bold text-slate-900 dark:text-slate-100 truncate">{{ $asset->original_name }}</p>
                        <p class="text-[10px] text-slate-400 font-mono">{{ $asset->formatted_size }} | {{ $asset->dimensions ?? 'SVG' }}</p>
                    </div>
                </x-ui.card>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="pt-4">
                {{ $assets->links() }}
            </div>

        </div>

        {{-- Right 1 Column: Asset Inspector Drawer --}}
        <div>
            <x-ui.card class="p-5 space-y-4 sticky top-20">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 dark:border-slate-800 pb-2">Asset Inspector</h3>

                <template x-if="selectedAsset">
                    <div class="space-y-4">
                        <div class="aspect-video rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-950 flex items-center justify-center">
                            <img :src="selectedAsset.url" :alt="selectedAsset.alt_text" class="w-full h-full object-contain">
                        </div>

                        <div class="space-y-1">
                            <p class="text-sm font-extrabold text-slate-900 dark:text-slate-100 truncate" x-text="selectedAsset.original_name"></p>
                            <p class="text-xs text-slate-400 font-mono" x-text="'URL: ' + selectedAsset.url"></p>
                        </div>

                        <form :action="'/admin/media/' + selectedAsset.id" method="POST" class="space-y-3 pt-2 border-t border-slate-200 dark:border-slate-800">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Alt Text (SEO)</label>
                                <x-ui.input type="text" name="alt_text" x-model="selectedAsset.alt_text" />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Caption / Credit</label>
                                <x-ui.textarea name="caption" x-model="selectedAsset.caption" rows="2" />
                            </div>

                            <x-ui.button type="submit" variant="brand" class="w-full text-xs">
                                Save Details
                            </x-ui.button>
                        </form>

                        <div class="pt-2 flex items-center justify-between gap-2 border-t border-slate-200 dark:border-slate-800">
                            <button type="button" x-on:click="copyUrl(selectedAsset.url)" class="text-xs text-brand-600 dark:text-brand-400 hover:underline font-bold">
                                📋 Copy Image URL
                            </button>

                            <form :action="'/admin/media/' + selectedAsset.id" method="POST" onsubmit="return confirm('Delete this media asset?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-600 dark:text-red-400 hover:underline font-bold">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </template>

                <template x-if="!selectedAsset">
                    <div class="text-center py-12 text-slate-400 text-xs italic">
                        Select an image from the library grid to inspect metadata, edit alt text, or copy link.
                    </div>
                </template>
            </x-ui.card>
        </div>

    </div>

</div>

<script>
function mediaManagerPage() {
    return {
        selectedAsset: null,

        selectAsset(asset) {
            this.selectedAsset = asset;
        },

        copyUrl(url) {
            navigator.clipboard.writeText(url);
            alert('Image URL copied to clipboard!');
        }
    }
}
</script>
@endsection
