<div x-data="mediaPickerModal()"
     x-on:open-media-picker.window="openModal($event.detail)"
     x-show="isOpen" x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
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
                                        <img :src="asset.url" :alt="asset.alt_text" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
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
                    <div x-show="activeTab === 'upload'" class="space-y-4 flex-1 flex flex-col justify-center">
                        <div class="p-8 border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-3xl bg-slate-50/50 dark:bg-slate-950/50 text-center space-y-4">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-500/10 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900 dark:text-slate-100">Upload High-Res Media</h4>
                                <p class="text-xs text-slate-500 mt-1">Files will be saved into target folder: <strong class="text-brand-600 dark:text-brand-400" x-text="targetFolder"></strong></p>
                            </div>

                            <div class="flex items-center justify-center gap-2 max-w-xs mx-auto">
                                <label class="text-xs text-slate-500 font-medium">Target Folder:</label>
                                <select x-model="targetFolder" class="text-xs py-1.5 px-3 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">
                                    <template x-for="f in folderList" :key="f.name">
                                        <option :value="f.name" x-text="f.label"></option>
                                    </template>
                                </select>
                            </div>

                            <input type="file" id="media-upload-input" multiple accept="image/*" x-on:change="uploadFiles($event)" class="hidden">
                            <button type="button" onclick="document.getElementById('media-upload-input').click()"
                                    class="px-5 py-2.5 rounded-xl bg-brand-600 text-white font-bold text-xs shadow-lg hover:bg-brand-500 transition-all inline-flex items-center gap-2">
                                📁 Select Files from Device
                            </button>
                        </div>
                    </div>

                </div>

                {{-- Right Column: Selected Asset Details & Insertion --}}
                <div class="space-y-4 bg-slate-50 dark:bg-slate-950 p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col justify-between h-full overflow-y-auto">
                    <div class="space-y-4">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200 dark:border-slate-800 pb-2">Asset Details</h4>

                        <template x-if="selectedAsset">
                            <div class="space-y-3">
                                <div class="relative rounded-xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-900 aspect-video flex items-center justify-center">
                                    <img :src="selectedAsset.url" :alt="selectedAsset.alt_text" class="w-full h-full object-contain">
                                </div>

                                <div class="space-y-1 text-xs">
                                    <p class="font-bold text-slate-900 dark:text-slate-100 truncate" x-text="selectedAsset.original_name"></p>
                                    <p class="text-[11px] text-slate-400 font-mono" x-text="(selectedAsset.dimensions || 'N/A') + ' | ' + selectedAsset.extension.toUpperCase() + ' | ' + (selectedAsset.folder || 'general')"></p>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Alt Text (SEO)</label>
                                    <input type="text" x-model="selectedAsset.alt_text" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Caption / Credit</label>
                                    <input type="text" x-model="selectedAsset.caption" class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
                                </div>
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
</div>

<script>
function mediaPickerModal() {
    return {
        isOpen: false,
        activeTab: 'library',
        assets: [],
        folderList: [],
        selectedAsset: null,
        loading: false,
        search: '',
        selectedFolder: 'all',
        targetFolder: 'general',
        targetCallback: null,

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

        async uploadFiles(event) {
            const files = event.target.files;
            if (!files.length) return;

            const formData = new FormData();
            for (let i = 0; i < files.length; i++) {
                formData.append('files[]', files[i]);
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
