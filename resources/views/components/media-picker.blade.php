<div x-data="mediaPickerModal()"
     x-on:open-media-picker.window="openModal($event.detail)"
     x-show="isOpen" x-cloak
     class="fixed inset-0 z-[60] overflow-y-auto"
     aria-labelledby="media-picker-title" role="dialog" aria-modal="true">

    {{-- Backdrop --}}
    <div x-show="isOpen" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-slate-950/80 backdrop-blur-md transition-opacity" x-on:click="closeModal()"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        {{-- Modal Container --}}
        <div x-show="isOpen" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full max-w-5xl rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden flex flex-col h-[85vh]">

            {{-- Header --}}
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="p-2 rounded-xl bg-brand-500/10 text-brand-600 dark:text-brand-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 dark:text-slate-100" id="media-picker-title">Advanced Media Library</h3>
                        <p class="text-xs text-slate-500">Select an asset or upload new media for your article, category, or topic.</p>
                    </div>
                </div>

                {{-- Tab Controls --}}
                <div class="flex items-center gap-2">
                    <div class="flex items-center p-1 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs font-bold">
                        <button type="button" x-on:click="activeTab = 'library'"
                                :class="activeTab === 'library' ? 'bg-white dark:bg-slate-900 text-brand-600 dark:text-brand-400 shadow-sm' : 'text-slate-500'"
                                class="px-3 py-1.5 rounded-lg transition-all">🖼️ Media Library</button>
                        <button type="button" x-on:click="activeTab = 'upload'"
                                :class="activeTab === 'upload' ? 'bg-white dark:bg-slate-900 text-brand-600 dark:text-brand-400 shadow-sm' : 'text-slate-500'"
                                class="px-3 py-1.5 rounded-lg transition-all">📤 Upload New</button>
                    </div>
                    <button type="button" x-on:click="closeModal()" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            {{-- Main Content Grid --}}
            <div class="flex-1 overflow-hidden p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left 2 Columns: Assets Grid / Upload Dropzone --}}
                <div class="lg:col-span-2 flex flex-col h-full overflow-hidden">

                    {{-- TAB 1: Media Library Grid --}}
                    <div x-show="activeTab === 'library'" class="flex-1 flex flex-col h-full overflow-hidden space-y-3">
                        {{-- Search & Filter Controls --}}
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="relative flex-1">
                                <input type="text" x-model="search" x-on:input.debounce.300ms="fetchAssets()" placeholder="Search media by filename or alt text..."
                                       class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-brand-500">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>

                            {{-- Folder Selector --}}
                            <div class="flex items-center gap-1">
                                <select x-model="selectedFolder" x-on:change="fetchAssets()" class="text-xs py-2 px-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300 font-medium">
                                    <option value="all">📁 All Folders</option>
                                    <template x-for="f in folderList" :key="f.name">
                                        <option :value="f.name" x-text="`📁 ${f.label} (${f.count})`"></option>
                                    </template>
                                </select>

                                <button type="button" x-on:click="createNewFolderPrompt()" title="Create New Folder"
                                        class="px-2.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-800 hover:bg-brand-500 hover:text-white dark:hover:bg-brand-600 transition-all font-extrabold">
                                    +📁
                                </button>
                            </div>
                        </div>

                        {{-- Active Folder Badge Indicator --}}
                        <div class="flex items-center justify-between px-1 shrink-0">
                            <span class="text-[11px] font-mono text-slate-400">
                                Folder: <strong class="text-brand-600 dark:text-brand-400 uppercase tracking-wider" x-text="selectedFolder"></strong>
                            </span>
                            <span class="text-[11px] text-slate-400 font-mono" x-text="`${assets.length} items loaded`"></span>
                        </div>

                        {{-- Assets Loading Spinner --}}
                        <div x-show="loading" class="flex-1 flex items-center justify-center py-12">
                            <svg class="animate-spin h-8 w-8 text-brand-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>

                        {{-- Asset Thumbnails Grid --}}
                        <div x-show="!loading" class="flex-1 overflow-y-auto pr-1 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 auto-rows-max">
                            <template x-for="asset in assets" :key="asset.id">
                                <div x-on:click="selectAsset(asset)"
                                     :class="selectedAsset && selectedAsset.id === asset.id ? 'ring-4 ring-brand-500 border-brand-500' : 'border-slate-200 dark:border-slate-800 hover:border-brand-400'"
                                     class="group relative rounded-2xl border overflow-hidden bg-slate-950 cursor-pointer transition-all p-1.5 shadow-sm block w-full">
                                    <div class="w-full aspect-square rounded-xl overflow-hidden bg-slate-900 relative flex items-center justify-center">
                                        <img :src="asset.thumbnail_url || asset.url" :alt="asset.alt_text" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                        <template x-if="selectedAsset && selectedAsset.id === asset.id">
                                            <div class="absolute top-2 right-2 p-1 bg-brand-600 text-white rounded-full shadow-lg z-10">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="p-1 pt-1.5">
                                        <p class="text-[10px] font-mono text-slate-300 dark:text-slate-400 truncate" x-text="asset.original_name"></p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Empty State --}}
                        <template x-if="!loading && assets.length === 0">
                            <div class="text-center py-12 bg-slate-50 dark:bg-slate-950 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800">
                                <p class="text-sm font-semibold text-slate-500">No media assets in folder <span class="font-mono text-brand-500" x-text="selectedFolder"></span>.</p>
                                <button type="button" x-on:click="activeTab = 'upload'" class="mt-2 text-xs text-brand-600 hover:underline font-bold">Upload to this folder &rarr;</button>
                            </div>
                        </template>
                    </div>

                    {{-- TAB 2: Upload Dropzone --}}
                    <div x-show="activeTab === 'upload'" class="space-y-4 flex-1 flex flex-col">
                        <div class="p-6 border-2 border-dashed rounded-3xl text-center space-y-3 transition-all"
                             :class="dragOver ? 'border-brand-500 bg-brand-500/5' : 'border-slate-300 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-950/50'"
                             x-on:dragover.prevent="dragOver = true" x-on:dragleave.prevent="dragOver = false" x-on:drop.prevent="handleDrop($event)">
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900 dark:text-slate-100">Upload High-Res Media</h4>
                                <p class="text-xs text-slate-500 mt-1">Drag &amp; drop files here, or click to browse. Supports PNG, WebP, JPG, SVG up to 10MB.</p>
                            </div>
                            <input type="file" id="media-upload-input" multiple accept="image/*" x-on:change="handleFileSelect($event)" class="hidden">
                            <button type="button" onclick="document.getElementById('media-upload-input').click()"
                                    class="px-5 py-2.5 rounded-xl bg-brand-600 text-white font-bold text-xs shadow-lg hover:bg-brand-500 transition-all inline-flex items-center gap-2">
                                📁 Select Files from Device
                            </button>
                        </div>

                        {{-- File Preview Queue --}}
                        <template x-if="pendingFiles.length > 0">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <h5 class="text-xs font-bold text-slate-700 dark:text-slate-300">Selected Files Preview (<span x-text="pendingFiles.length"></span>)</h5>
                                    <button type="button" x-on:click="clearPendingFiles()" class="text-xs text-red-500 hover:underline font-bold">Clear All</button>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 max-h-[300px] overflow-y-auto p-1">
                                    <template x-for="(file, index) in pendingFiles" :key="index">
                                        <div class="relative group rounded-2xl border border-slate-200 dark:border-slate-800 overflow-hidden bg-slate-950 aspect-square">
                                            <img :src="file.preview" :alt="file.name" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-slate-950/0 group-hover:bg-slate-950/40 transition-all flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 gap-1">
                                                <button type="button" x-on:click="previewPendingFile(index)"
                                                        class="px-2.5 py-1 rounded-lg bg-white/90 text-slate-900 text-[10px] font-bold shadow flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    Preview
                                                </button>
                                                <button type="button" x-on:click="removePendingFile(index)"
                                                        class="px-2.5 py-1 rounded-lg bg-red-500/90 text-white text-[10px] font-bold shadow flex items-center gap-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    Remove
                                                </button>
                                            </div>
                                            <div class="absolute bottom-0 left-0 right-0 bg-slate-950/80 backdrop-blur-md px-2 py-1">
                                                <p class="text-[9px] text-white font-mono truncate" x-text="file.name"></p>
                                                <p class="text-[8px] text-slate-400 font-mono" x-text="file.sizeText"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <button type="button" x-on:click="uploadPendingFiles()"
                                        class="w-full py-3 rounded-xl bg-brand-600 text-white text-xs font-extrabold shadow-lg hover:bg-brand-500 transition-all flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                    Upload <span x-text="pendingFiles.length"></span> File(s) Now
                                </button>
                            </div>
                        </template>
                    </div>

                </div>

                {{-- Right Column: Selected Asset Details & Insertion --}}
                <div class="space-y-4 bg-slate-50 dark:bg-slate-950 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col justify-between h-full overflow-y-auto">
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 dark:border-slate-800 pb-2">Asset Details</h4>

                        <template x-if="selectedAsset">
                            <div class="space-y-3">
                                <div class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-900 aspect-video flex items-center justify-center group">
                                    <img :src="selectedAsset.url" :alt="selectedAsset.alt_text" class="w-full h-full object-contain">
                                    <button type="button" x-on:click="openLightbox(selectedAsset)"
                                            class="absolute top-2 right-2 p-2 rounded-xl bg-slate-950/80 text-white opacity-0 group-hover:opacity-100 transition-all hover:bg-brand-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4m8 0h4v4m-4 12v4h-4m-8 0H4v-4"/></svg>
                                    </button>
                                </div>

                                <div class="space-y-1 text-xs">
                                    <p class="font-bold text-slate-900 dark:text-slate-100 truncate" x-text="selectedAsset.original_name"></p>
                                    <p class="text-[11px] text-slate-400 font-mono" x-text="(selectedAsset.dimensions || 'N/A') + ' | ' + selectedAsset.extension.toUpperCase() + ' | ' + (selectedAsset.folder || 'general')"></p>
                                </div>

                                <button type="button" x-on:click="openLightbox(selectedAsset)"
                                        class="w-full py-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-xs font-bold hover:bg-slate-200 dark:hover:bg-slate-700 transition-all flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Full Size Preview
                                </button>
                            </div>
                        </template>

                        <template x-if="!selectedAsset">
                            <div class="text-center py-12 text-slate-400 text-xs italic">
                                Select an image from the library to view details and insert into your workspace.
                            </div>
                        </template>
                    </div>

                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-2 shrink-0">
                        <button type="button" x-on:click="confirmSelection()" ::disabled="!selectedAsset"
                                class="w-full py-2.5 rounded-xl bg-brand-600 text-white text-xs font-extrabold shadow-md hover:bg-brand-500 transition-all disabled:opacity-50">
                            Confirm &amp; Insert Media
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- Lightbox Preview Modal --}}
    <div x-show="lightboxAsset" x-cloak
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
         x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-slate-950/95 backdrop-blur-md" x-on:click="closeLightbox()"></div>
        <div class="relative max-w-5xl w-full max-h-[90vh] flex flex-col rounded-3xl bg-slate-900 border border-slate-800 shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800 bg-slate-950/50">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="p-2 rounded-xl bg-brand-500/10 text-brand-400 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-slate-100 truncate" x-text="lightboxAsset?.original_name || lightboxAsset?.name"></p>
                        <p class="text-xs text-slate-400 font-mono" x-text="(lightboxAsset?.dimensions || 'N/A') + ' | ' + (lightboxAsset?.extension || '').toUpperCase() + ' | ' + (lightboxAsset?.formatted_size || lightboxAsset?.sizeText || '')"></p>
                    </div>
                </div>
                <button type="button" x-on:click="closeLightbox()" class="p-2 rounded-xl text-slate-400 hover:bg-slate-800 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 overflow-auto flex items-center justify-center p-8 bg-slate-950/30" style="min-height: 250px;">
                <template x-if="lightboxAsset">
                    <img :src="lightboxAsset.url || lightboxAsset.preview" :alt="lightboxAsset.alt_text || lightboxAsset.name"
                         class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-2xl">
                </template>
            </div>
        </div>
    </div>

</div>

<script>
function mediaPickerModal() {
    return {
        isOpen: false,
        activeTab: 'library',
        assets: [],
        selectedAsset: null,
        loading: false,
        search: '',
        selectedFolder: 'all',
        targetFolder: 'general',
        targetCallback: null,
        lightboxAsset: null,
        dragOver: false,
        pendingFiles: [],

        openModal(detail = {}) {
            this.isOpen = true;
            this.targetCallback = detail.callback || null;
            if (detail.folder) {
                this.selectedFolder = detail.folder;
                this.targetFolder = detail.folder;
            } else if (detail.context) {
                this.selectedFolder = detail.context;
                this.targetFolder = detail.context;
            } else {
                this.selectedFolder = 'all';
                this.targetFolder = 'general';
            }
            this.fetchFolders();
            this.fetchAssets();
        },

        closeModal() {
            this.isOpen = false;
        },

        openLightbox(asset) {
            this.lightboxAsset = asset;
        },

        closeLightbox() {
            this.lightboxAsset = null;
        },

        previewPendingFile(index) {
            if (this.pendingFiles[index]) {
                this.lightboxAsset = this.pendingFiles[index];
            }
        },

        formatFileSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(2) + ' MB';
            if (bytes >= 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return bytes + ' bytes';
        },

        handleFileSelect(event) {
            this.addPendingFiles(event.target.files);
            event.target.value = '';
        },

        handleDrop(event) {
            this.dragOver = false;
            const files = event.dataTransfer.files;
            if (files.length) this.addPendingFiles(files);
        },

        addPendingFiles(files) {
            for (let file of files) {
                if (!file.type.startsWith('image/')) continue;
                const reader = new FileReader();
                const fileObj = {
                    name: file.name,
                    size: file.size,
                    sizeText: this.formatFileSize(file.size),
                    type: file.type,
                    file: file,
                    preview: ''
                };
                reader.onload = (e) => {
                    fileObj.preview = e.target.result;
                };
                reader.readAsDataURL(file);
                this.pendingFiles.push(fileObj);
            }
        },

        removePendingFile(index) {
            this.pendingFiles.splice(index, 1);
        },

        clearPendingFiles() {
            this.pendingFiles = [];
        },

        async uploadPendingFiles() {
            if (!this.pendingFiles.length) return;
            const formData = new FormData();
            for (let i = 0; i < this.pendingFiles.length; i++) {
                formData.append('files[]', this.pendingFiles[i].file);
            }
            formData.append('folder', this.targetFolder);
            formData.append('category', this.targetFolder);
            formData.append('_token', '{{ csrf_token() }}');

            this.loading = true;
            try {
                const res = await fetch('/admin/media', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData
                });
                const json = await res.json();
                if (json.success && json.assets.length > 0) {
                    this.selectedAsset = json.assets[0];
                    this.pendingFiles = [];
                    this.activeTab = 'library';
                    this.selectedFolder = this.targetFolder;
                    await this.fetchFolders();
                    await this.fetchAssets();
                }
            } catch (err) {
                console.error('Upload failed:', err);
            } finally {
                this.loading = false;
            }
        },

        async fetchFolders() {
            try {
                const res = await fetch('/admin/api/media/folders', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) {
                    this.folderList = json.folders;
                }
            } catch (err) {
                console.error('Failed to fetch folders:', err);
            }
        },

        async fetchAssets() {
            this.loading = true;
            try {
                const url = '/admin/api/media?search=' + encodeURIComponent(this.search) + '&folder=' + this.selectedFolder;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) {
                    this.assets = json.data;
                    if (this.assets.length > 0 && (!this.selectedAsset || !this.assets.some(a => a.id === this.selectedAsset.id))) {
                        this.selectedAsset = this.assets[0];
                    }
                }
            } catch (err) {
                console.error('Failed to fetch media assets:', err);
            } finally {
                this.loading = false;
            }
        },

        async createNewFolderPrompt() {
            const folderName = prompt('Enter new folder name (e.g. promotions, products):');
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
                    await this.fetchFolders();
                    this.selectedFolder = json.folder.name;
                    this.targetFolder = json.folder.name;
                    await this.fetchAssets();
                } else {
                    alert(json.message || 'Failed to create folder');
                }
            } catch (err) {
                console.error('Failed to create folder:', err);
            }
        },

        selectAsset(asset) {
            this.selectedAsset = asset;
        },

        confirmSelection() {
            if (this.selectedAsset && typeof this.targetCallback === 'function') {
                this.targetCallback(this.selectedAsset);
            } else if (this.selectedAsset && window.mediaPickerCallback) {
                window.mediaPickerCallback(this.selectedAsset);
            }
            this.closeModal();
        }
    }
}
</script>
