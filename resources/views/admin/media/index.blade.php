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
            <p class="text-xs text-slate-500 mt-1">Organize media into custom folders, filter assets, and manage upload destinations seamlessly.</p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs font-mono text-slate-400">{{ $totalCount }} items | {{ number_format($totalSize / 1048576, 2) }} MB total</span>
            
            <x-ui.button type="button" variant="outline" x-on:click="openFolderModal()">
                📁 + Create Folder
            </x-ui.button>

            <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" id="media-page-upload-form">
                @csrf
                <input type="hidden" name="folder" :value="currentFolder">
                <input type="file" name="files[]" id="media-page-file-input" multiple accept="image/*" onchange="document.getElementById('media-page-upload-form').submit()" class="hidden">
                <x-ui.button type="button" variant="brand" onclick="document.getElementById('media-page-file-input').click()">
                    ➕ Upload New Media
                </x-ui.button>
            </form>
        </div>
    </x-ui.card>

    {{-- Folder Navigation Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-200 dark:border-slate-800">
        <a href="{{ route('admin.media.index') }}"
           class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border {{ !request('folder') || request('folder') == 'all' ? 'bg-brand-600 text-white border-brand-600 shadow-md' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-transparent hover:border-slate-300' }}">
            <span>📁 All Assets</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-950/20 text-current">{{ $totalCount }}</span>
        </a>

        @foreach($folders as $folderName => $count)
        <a href="{{ route('admin.media.index', ['folder' => $folderName]) }}"
           class="px-4 py-2 rounded-xl text-xs font-bold transition-all flex items-center gap-2 border {{ request('folder') == $folderName ? 'bg-brand-600 text-white border-brand-600 shadow-md' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 border-transparent hover:border-slate-300' }}">
            <span>📁 {{ \Illuminate\Support\Str::title(str_replace('-', ' ', $folderName)) }}</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-950/20 text-current">{{ $count }}</span>
        </a>
        @endforeach
    </div>

    {{-- Main Media Grid & Inspector --}}
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

        {{-- Left 3 Columns: Filters & Assets Grid --}}
        <div class="lg:col-span-3 space-y-4">

            {{-- Filter Bar --}}
            <x-ui.card class="p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <form action="{{ route('admin.media.index') }}" method="GET" class="flex-1 flex items-center gap-3 w-full">
                    @if(request('folder'))
                        <input type="hidden" name="folder" value="{{ request('folder') }}">
                    @endif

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
                @forelse($assets as $asset)
                <x-ui.card class="group relative p-2 overflow-hidden hover:border-brand-500 transition-all cursor-pointer"
                           x-on:click="selectAsset({{ json_encode($asset) }})">
                    <div class="w-full h-36 shrink-0 rounded-xl overflow-hidden bg-slate-950 flex items-center justify-center relative" style="aspect-ratio: 1 / 1;">
                        <img src="{{ $asset->url }}" alt="{{ $asset->alt_text }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute top-2 left-2 flex gap-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-950/80 text-white backdrop-blur-md">{{ $asset->extension }}</span>
                        </div>
                        <div class="absolute bottom-2 right-2">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-mono uppercase bg-brand-600/90 text-white backdrop-blur-md">{{ $asset->folder ?? 'general' }}</span>
                        </div>
                        {{-- Quick Preview Button Overlay --}}
                        <button type="button" x-on:click.stop="openPreview({{ json_encode($asset) }})"
                                class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/30 transition-all flex items-center justify-center opacity-0 group-hover:opacity-100">
                            <span class="px-3 py-1.5 rounded-xl bg-white/90 text-slate-900 text-xs font-bold shadow-lg backdrop-blur-md flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Preview
                            </span>
                        </button>
                    </div>
                    <div class="p-2">
                        <p class="text-xs font-bold text-slate-900 dark:text-slate-100 truncate">{{ $asset->original_name }}</p>
                        <p class="text-[10px] text-slate-400 font-mono">{{ $asset->formatted_size }} | {{ $asset->dimensions ?? 'N/A' }}</p>
                    </div>
                </x-ui.card>
                @empty
                <div class="col-span-full py-16 text-center bg-slate-50 dark:bg-slate-950 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800">
                    <p class="text-sm font-bold text-slate-500">No media assets found in this view.</p>
                    <p class="text-xs text-slate-400 mt-1">Upload a file or create a new folder above to start organizing.</p>
                </div>
                @endforelse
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
                        <div class="aspect-video rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-950 flex items-center justify-center relative group">
                            <img :src="selectedAsset.url" :alt="selectedAsset.alt_text" class="w-full h-full object-contain">
                            <button type="button" x-on:click="openPreview(selectedAsset)"
                                    class="absolute top-2 right-2 p-2 rounded-xl bg-slate-950/80 text-white opacity-0 group-hover:opacity-100 transition-all hover:bg-brand-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4m8 0h4v4m-4 12v4h-4m-8 0H4v-4"/></svg>
                            </button>
                        </div>

                        <div class="space-y-1">
                            <p class="text-sm font-extrabold text-slate-900 dark:text-slate-100 truncate" x-text="selectedAsset.original_name"></p>
                            <p class="text-xs text-slate-400 font-mono" x-text="'URL: ' + selectedAsset.url"></p>
                            <p class="text-xs text-brand-600 dark:text-brand-400 font-mono font-bold" x-text="'Folder: ' + (selectedAsset.folder || 'general')"></p>
                        </div>

                        <button type="button" x-on:click="openPreview(selectedAsset)"
                                class="w-full py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Full Size Preview
                        </button>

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

                            <div>
                                <label class="block text-xs font-semibold text-slate-500 mb-1">Assigned Folder</label>
                                <select name="folder" x-model="selectedAsset.folder" class="w-full text-xs py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">
                                    @foreach($folders as $fName => $count)
                                        <option value="{{ $fName }}">{{ \Illuminate\Support\Str::title(str_replace('-', ' ', $fName)) }}</option>
                                    @endforeach
                                </select>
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
                        Select an image from the library grid to inspect metadata, edit alt text, or move folders.
                    </div>
                </template>
            </x-ui.card>
        </div>

    </div>

    {{-- Fullscreen Lightbox Preview Modal --}}
    <div x-show="previewAsset" x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-md" x-on:click="closePreview()"></div>

        {{-- Preview Container --}}
        <div class="relative max-w-7xl w-full max-h-[90vh] flex flex-col rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl overflow-hidden">

            {{-- Preview Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="p-2 rounded-xl bg-brand-500/10 text-brand-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-100 truncate" x-text="previewAsset?.original_name"></p>
                        <p class="text-xs text-slate-400 font-mono" x-text="(previewAsset?.dimensions || 'N/A') + ' | ' + (previewAsset?.extension || '').toUpperCase() + ' | ' + (previewAsset?.formatted_size || previewAsset?.file_size || '')"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" x-on:click="copyUrl(previewAsset?.url)"
                            class="px-3 py-1.5 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        Copy URL
                    </button>
                    <button type="button" x-on:click="closePreview()"
                            class="p-2 rounded-xl text-slate-400 hover:bg-slate-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Preview Image Area --}}
            <div class="flex-1 overflow-auto flex items-center justify-center p-8 bg-slate-950/30" style="min-height: 300px;">
                <template x-if="previewAsset">
                    <img :src="previewAsset.url" :alt="previewAsset.alt_text"
                         class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-2xl"
                         style="image-rendering: -webkit-optimize-contrast;">
                </template>
            </div>

            {{-- Preview Footer: Metadata --}}
            <div class="px-6 py-4 border-t border-slate-800 bg-slate-950/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-brand-600/20 text-brand-400" x-text="previewAsset?.extension?.toUpperCase()"></span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-800 text-slate-300" x-text="previewAsset?.folder || 'general'"></span>
                    <span class="px-3 py-1 rounded-full text-xs font-mono text-slate-400" x-text="previewAsset?.dimensions || 'Dimensions N/A'"></span>
                </div>
                <div class="flex items-center gap-2">
                    <a :href="previewAsset?.url" target="_blank"
                       class="px-4 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold shadow-md hover:bg-brand-500 transition-all flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Open Original
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function mediaManagerPage() {
    return {
        selectedAsset: null,
        previewAsset: null,
        currentFolder: '{{ request('folder') ?? 'general' }}',

        selectAsset(asset) {
            this.selectedAsset = asset;
        },

        openPreview(asset) {
            this.previewAsset = asset;
        },

        closePreview() {
            this.previewAsset = null;
        },

        copyUrl(url) {
            navigator.clipboard.writeText(url);
            alert('Image URL copied to clipboard!');
        },

        async openFolderModal() {
            const folderName = prompt('Enter new folder name (e.g. promotions, banners):');
            if (!folderName || !folderName.trim()) return;

            try {
                const res = await fetch('/admin/api/media/folders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ name: folderName.trim() })
                });
                const json = await res.json();
                if (json.success) {
                    window.location.href = '/admin/media?folder=' + json.folder.name;
                } else {
                    alert(json.message || 'Failed to create folder');
                }
            } catch (err) {
                console.error('Failed to create folder:', err);
            }
        }
    }
}
</script>
@endsection
