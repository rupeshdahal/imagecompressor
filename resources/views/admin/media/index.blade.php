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
                        <img src="{{ $asset->thumbnail_url }}" alt="{{ $asset->alt_text }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                        <div class="absolute top-2 left-2 flex gap-1">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-slate-950/80 text-white backdrop-blur-md">{{ $asset->extension }}</span>
                        </div>
                        <div class="absolute bottom-2 right-2">
                            <span class="px-2 py-0.5 rounded-full text-[9px] font-mono uppercase bg-brand-600/90 text-white backdrop-blur-md">{{ $asset->folder ?? 'general' }}</span>
                        </div>
                        {{-- Quick Action Buttons Overlay --}}
                        <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/40 transition-all flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100">
                            <button type="button" x-on:click.stop="openPreview({{ json_encode($asset) }})"
                                    class="p-2 rounded-xl bg-white/90 text-slate-900 shadow-lg backdrop-blur-md hover:bg-white" title="Preview">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                            @if(str_contains($asset->mime_type, 'image') && $asset->extension !== 'svg')
                            <button type="button" x-on:click.stop="openEditor({{ json_encode($asset) }})"
                                    class="p-2 rounded-xl bg-brand-600/90 text-white shadow-lg backdrop-blur-md hover:bg-brand-500" title="Edit Image">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            @endif
                        </div>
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

                        <div class="flex items-center gap-2">
                            <button type="button" x-on:click="openPreview(selectedAsset)"
                                    class="flex-1 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-all flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Preview
                            </button>
                            <button type="button" x-on:click="openEditor(selectedAsset)"
                                    class="flex-1 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-500 transition-all flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                Edit
                            </button>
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

    {{-- Image Editor Modal --}}
    <div x-show="editorOpen" x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-md" x-on:click="closeEditor()"></div>
        <div class="relative max-w-6xl w-full max-h-[92vh] flex flex-col rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl overflow-hidden">

            {{-- Editor Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-brand-500/10 text-brand-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-100">Image Editor</h3>
                        <p class="text-xs text-slate-400" x-text="editorAsset?.original_name"></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="closeEditor()" class="p-2 rounded-xl text-slate-400 hover:bg-slate-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Editor Body --}}
            <div class="flex flex-1 overflow-hidden">

                {{-- Canvas Area --}}
                <div class="flex-1 flex items-center justify-center p-6 bg-slate-950/30 overflow-auto relative">
                    <template x-if="editorAsset">
                        <div class="relative inline-block" x-ref="editorCanvas">
                            <img :src="editorImageUrl" :alt="editorAsset?.alt_text"
                                 class="max-w-full max-h-[60vh] object-contain rounded-2xl shadow-2xl select-none"
                                 x-ref="editorImage"
                                 x-on:load="onEditorImageLoad()">

                            {{-- Crop Overlay --}}
                            <template x-if="editorTool === 'crop'">
                                <div class="absolute inset-0 cursor-crosshair"
                                     x-on:mousedown="startCrop($event)"
                                     x-on:mousemove="updateCrop($event)"
                                     x-on:mouseup="endCrop($event)"
                                     x-on:mouseleave="endCrop($event)">
                                    <div x-show="cropRect.w > 0"
                                         class="absolute border-2 border-brand-500 bg-brand-500/20"
                                         :style="'left:' + cropRect.x + 'px;top:' + cropRect.y + 'px;width:' + cropRect.w + 'px;height:' + cropRect.h + 'px'"></div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                {{-- Tools Sidebar --}}
                <div class="w-72 shrink-0 border-l border-slate-800 bg-slate-950/50 overflow-y-auto p-4 space-y-4">

                    {{-- Tool Tabs --}}
                    <div class="flex gap-1 bg-slate-900 rounded-xl p-1">
                        <button type="button" x-on:click="editorTool = 'crop'"
                                :class="editorTool === 'crop' ? 'bg-brand-600 text-white' : 'text-slate-400 hover:text-slate-200'"
                                class="flex-1 py-1.5 rounded-lg text-xs font-bold transition-all">Crop</button>
                        <button type="button" x-on:click="editorTool = 'rotate'"
                                :class="editorTool === 'rotate' ? 'bg-brand-600 text-white' : 'text-slate-400 hover:text-slate-200'"
                                class="flex-1 py-1.5 rounded-lg text-xs font-bold transition-all">Rotate</button>
                        <button type="button" x-on:click="editorTool = 'adjust'"
                                :class="editorTool === 'adjust' ? 'bg-brand-600 text-white' : 'text-slate-400 hover:text-slate-200'"
                                class="flex-1 py-1.5 rounded-lg text-xs font-bold transition-all">Adjust</button>
                    </div>

                    {{-- Crop Tool --}}
                    <div x-show="editorTool === 'crop'" class="space-y-3">
                        <p class="text-xs text-slate-400">Drag on the image to select a crop region, then click Apply Crop.</p>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <label class="text-slate-500 font-semibold">X</label>
                                <input type="number" x-model.number="cropInput.x" class="w-full px-2 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="text-slate-500 font-semibold">Y</label>
                                <input type="number" x-model.number="cropInput.y" class="w-full px-2 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="text-slate-500 font-semibold">Width</label>
                                <input type="number" x-model.number="cropInput.w" class="w-full px-2 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-200 text-xs">
                            </div>
                            <div>
                                <label class="text-slate-500 font-semibold">Height</label>
                                <input type="number" x-model.number="cropInput.h" class="w-full px-2 py-1.5 rounded-lg bg-slate-900 border border-slate-800 text-slate-200 text-xs">
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" x-on:click="syncCropToInput()" class="flex-1 py-2 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700">Use Selection</button>
                            <button type="button" x-on:click="applyCrop()" :disabled="editing"
                                    class="flex-1 py-2 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-500 disabled:opacity-50">Apply Crop</button>
                        </div>
                    </div>

                    {{-- Rotate Tool --}}
                    <div x-show="editorTool === 'rotate'" class="space-y-3">
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" x-on:click="applyRotate(-90)" :disabled="editing"
                                    class="py-3 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 disabled:opacity-50 flex flex-col items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                90° CCW
                            </button>
                            <button type="button" x-on:click="applyRotate(90)" :disabled="editing"
                                    class="py-3 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 disabled:opacity-50 flex flex-col items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="transform: scaleX(-1)"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                90° CW
                            </button>
                            <button type="button" x-on:click="applyFlip('horizontal')" :disabled="editing"
                                    class="py-3 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 disabled:opacity-50 flex flex-col items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 5h8m-8 5h8"/></svg>
                                Flip H
                            </button>
                            <button type="button" x-on:click="applyFlip('vertical')" :disabled="editing"
                                    class="py-3 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 disabled:opacity-50 flex flex-col items-center gap-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="transform: rotate(90deg)"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 5h8m-8 5h8"/></svg>
                                Flip V
                            </button>
                        </div>
                    </div>

                    {{-- Adjust Tool --}}
                    <div x-show="editorTool === 'adjust'" class="space-y-4">
                        <div>
                            <label class="text-xs text-slate-400 font-semibold flex justify-between">
                                <span>Brightness</span>
                                <span x-text="adjustInput.brightness"></span>
                            </label>
                            <input type="range" x-model.number="adjustInput.brightness" min="-100" max="100" class="w-full accent-brand-500">
                        </div>
                        <div>
                            <label class="text-xs text-slate-400 font-semibold flex justify-between">
                                <span>Contrast</span>
                                <span x-text="adjustInput.contrast"></span>
                            </label>
                            <input type="range" x-model.number="adjustInput.contrast" min="-100" max="100" class="w-full accent-brand-500">
                        </div>
                        <div>
                            <label class="text-xs text-slate-400 font-semibold flex justify-between">
                                <span>Blur</span>
                                <span x-text="adjustInput.blur"></span>
                            </label>
                            <input type="range" x-model.number="adjustInput.blur" min="0" max="20" class="w-full accent-brand-500">
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" x-on:click="adjustInput.grayscale = !adjustInput.grayscale"
                                    :class="adjustInput.grayscale ? 'bg-brand-600 text-white' : 'bg-slate-800 text-slate-300'"
                                    class="flex-1 py-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Grayscale
                            </button>
                        </div>
                        <button type="button" x-on:click="applyAdjust()" :disabled="editing"
                                class="w-full py-2.5 rounded-xl bg-brand-600 text-white text-xs font-bold hover:bg-brand-500 disabled:opacity-50">
                            Apply Adjustments
                        </button>
                    </div>

                    {{-- Resize Tool (always visible) --}}
                    <div class="pt-3 border-t border-slate-800 space-y-2">
                        <h4 class="text-xs font-bold text-slate-300">Quick Resize</h4>
                        <div class="grid grid-cols-3 gap-1.5">
                            <button type="button" x-on:click="applyResize(1920, 1080)" :disabled="editing"
                                    class="py-2 rounded-lg bg-slate-800 text-slate-300 text-[10px] font-bold hover:bg-slate-700 disabled:opacity-50">1920px</button>
                            <button type="button" x-on:click="applyResize(1280, 720)" :disabled="editing"
                                    class="py-2 rounded-lg bg-slate-800 text-slate-300 text-[10px] font-bold hover:bg-slate-700 disabled:opacity-50">1280px</button>
                            <button type="button" x-on:click="applyResize(800, 600)" :disabled="editing"
                                    class="py-2 rounded-lg bg-slate-800 text-slate-300 text-[10px] font-bold hover:bg-slate-700 disabled:opacity-50">800px</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Editor Footer --}}
            <div class="flex items-center justify-between px-6 py-3 border-t border-slate-800 bg-slate-950/50">
                <p class="text-xs text-slate-400" x-text="editorStatus"></p>
                <div class="flex items-center gap-2">
                    <button type="button" x-on:click="closeEditor()"
                            class="px-4 py-2 rounded-xl bg-slate-800 text-slate-300 text-xs font-bold hover:bg-slate-700 transition-all">Close</button>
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
        editorOpen: false,
        editorAsset: null,
        editorImageUrl: '',
        editorTool: 'crop',
        editing: false,
        editorStatus: '',
        cropRect: { x: 0, y: 0, w: 0, h: 0 },
        cropInput: { x: 0, y: 0, w: 0, h: 0 },
        cropDragging: false,
        cropStart: { x: 0, y: 0 },
        adjustInput: { brightness: 0, contrast: 0, blur: 0, grayscale: false },

        selectAsset(asset) {
            this.selectedAsset = asset;
        },

        openPreview(asset) {
            this.previewAsset = asset;
        },

        closePreview() {
            this.previewAsset = null;
        },

        openEditor(asset) {
            this.editorAsset = asset;
            this.editorImageUrl = asset.url + '?t=' + Date.now();
            this.editorOpen = true;
            this.editorTool = 'crop';
            this.editorStatus = 'Ready to edit.';
            this.cropRect = { x: 0, y: 0, w: 0, h: 0 };
            this.cropInput = { x: 0, y: 0, w: 0, h: 0 };
            this.adjustInput = { brightness: 0, contrast: 0, blur: 0, grayscale: false };
        },

        closeEditor() {
            this.editorOpen = false;
            this.editorAsset = null;
        },

        onEditorImageLoad() {
            const img = this.$refs.editorImage;
            if (img) {
                this.cropInput.w = img.naturalWidth;
                this.cropInput.h = img.naturalHeight;
            }
        },

        startCrop(e) {
            const img = this.$refs.editorImage;
            if (!img) return;
            const rect = img.getBoundingClientRect();
            this.cropDragging = true;
            this.cropStart = { x: e.clientX - rect.left, y: e.clientY - rect.top };
            this.cropRect = { x: this.cropStart.x, y: this.cropStart.y, w: 0, h: 0 };
        },

        updateCrop(e) {
            if (!this.cropDragging) return;
            const img = this.$refs.editorImage;
            if (!img) return;
            const rect = img.getBoundingClientRect();
            const cx = e.clientX - rect.left;
            const cy = e.clientY - rect.top;
            this.cropRect = {
                x: Math.min(this.cropStart.x, cx),
                y: Math.min(this.cropStart.y, cy),
                w: Math.abs(cx - this.cropStart.x),
                h: Math.abs(cy - this.cropStart.y),
            };
        },

        endCrop(e) {
            if (!this.cropDragging) return;
            this.cropDragging = false;
        },

        syncCropToInput() {
            const img = this.$refs.editorImage;
            if (!img || this.cropRect.w < 5) return;
            const scaleX = img.naturalWidth / img.clientWidth;
            const scaleY = img.naturalHeight / img.clientHeight;
            this.cropInput.x = Math.round(this.cropRect.x * scaleX);
            this.cropInput.y = Math.round(this.cropRect.y * scaleY);
            this.cropInput.w = Math.round(this.cropRect.w * scaleX);
            this.cropInput.h = Math.round(this.cropRect.h * scaleY);
        },

        async applyCrop() {
            if (!this.editorAsset) return;
            this.editing = true;
            this.editorStatus = 'Cropping image...';
            try {
                const res = await fetch('/admin/media/' + this.editorAsset.id + '/edit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        action: 'crop',
                        x: this.cropInput.x,
                        y: this.cropInput.y,
                        width: this.cropInput.w,
                        height: this.cropInput.h,
                    })
                });
                const json = await res.json();
                if (json.success) {
                    this.editorAsset = json.asset;
                    this.selectedAsset = json.asset;
                    this.editorImageUrl = json.asset.url + '?t=' + Date.now();
                    this.editorStatus = 'Crop applied successfully.';
                    this.cropRect = { x: 0, y: 0, w: 0, h: 0 };
                } else {
                    this.editorStatus = 'Error: ' + (json.message || 'Crop failed');
                }
            } catch (err) {
                this.editorStatus = 'Error: ' + err.message;
            } finally {
                this.editing = false;
            }
        },

        async applyRotate(angle) {
            if (!this.editorAsset) return;
            this.editing = true;
            this.editorStatus = 'Rotating image...';
            try {
                const res = await fetch('/admin/media/' + this.editorAsset.id + '/edit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: 'rotate', angle: angle })
                });
                const json = await res.json();
                if (json.success) {
                    this.editorAsset = json.asset;
                    this.selectedAsset = json.asset;
                    this.editorImageUrl = json.asset.url + '?t=' + Date.now();
                    this.editorStatus = 'Rotated ' + angle + '° successfully.';
                } else {
                    this.editorStatus = 'Error: ' + (json.message || 'Rotate failed');
                }
            } catch (err) {
                this.editorStatus = 'Error: ' + err.message;
            } finally {
                this.editing = false;
            }
        },

        async applyFlip(direction) {
            if (!this.editorAsset) return;
            this.editing = true;
            this.editorStatus = 'Flipping image...';
            try {
                const res = await fetch('/admin/media/' + this.editorAsset.id + '/edit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: 'flip', direction: direction })
                });
                const json = await res.json();
                if (json.success) {
                    this.editorAsset = json.asset;
                    this.selectedAsset = json.asset;
                    this.editorImageUrl = json.asset.url + '?t=' + Date.now();
                    this.editorStatus = 'Flipped ' + direction + ' successfully.';
                } else {
                    this.editorStatus = 'Error: ' + (json.message || 'Flip failed');
                }
            } catch (err) {
                this.editorStatus = 'Error: ' + err.message;
            } finally {
                this.editing = false;
            }
        },

        async applyResize(maxW, maxH) {
            if (!this.editorAsset) return;
            this.editing = true;
            this.editorStatus = 'Resizing image...';
            try {
                const res = await fetch('/admin/media/' + this.editorAsset.id + '/edit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ action: 'resize', max_width: maxW, max_height: maxH })
                });
                const json = await res.json();
                if (json.success) {
                    this.editorAsset = json.asset;
                    this.selectedAsset = json.asset;
                    this.editorImageUrl = json.asset.url + '?t=' + Date.now();
                    this.editorStatus = 'Resized to max ' + maxW + 'x' + maxH + ' successfully.';
                } else {
                    this.editorStatus = 'Error: ' + (json.message || 'Resize failed');
                }
            } catch (err) {
                this.editorStatus = 'Error: ' + err.message;
            } finally {
                this.editing = false;
            }
        },

        async applyAdjust() {
            if (!this.editorAsset) return;
            this.editing = true;
            this.editorStatus = 'Applying adjustments...';
            try {
                const res = await fetch('/admin/media/' + this.editorAsset.id + '/edit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        action: 'adjust',
                        brightness: this.adjustInput.brightness,
                        contrast: this.adjustInput.contrast,
                        blur: this.adjustInput.blur,
                        grayscale: this.adjustInput.grayscale,
                    })
                });
                const json = await res.json();
                if (json.success) {
                    this.editorAsset = json.asset;
                    this.selectedAsset = json.asset;
                    this.editorImageUrl = json.asset.url + '?t=' + Date.now();
                    this.editorStatus = 'Adjustments applied successfully.';
                } else {
                    this.editorStatus = 'Error: ' + (json.message || 'Adjust failed');
                }
            } catch (err) {
                this.editorStatus = 'Error: ' + err.message;
            } finally {
                this.editing = false;
            }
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
