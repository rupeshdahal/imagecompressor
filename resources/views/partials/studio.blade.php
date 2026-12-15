{{-- ======================== STUDIO TAB (client-side compress + convert) ======================== --}}
<div x-show="activeTab === 'studio'" x-transition.opacity.duration.200ms
     x-data="studio()" x-init="initStudio()" x-cloak
     x-on:dragover.window.prevent="if (activeTab === 'studio') dragging = true"
     x-on:dragleave.window.prevent="if (!$event.relatedTarget) dragging = false"
     x-on:drop.window.prevent="if (activeTab === 'studio') onDrop($event); dragging = false"
     x-on:keydown.escape.window="closeCompare()">

    {{-- Privacy strip --}}
    <div class="flex items-center justify-center gap-2 text-xs text-gray-500 mb-3">
        <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        <span><strong class="text-gray-700">100% private.</strong> Images are compressed in your browser and never uploaded.</span>
    </div>

    {{-- Drop zone --}}
    <label class="block cursor-pointer rounded-3xl border-2 border-dashed transition-all duration-200 text-center"
           :class="[dragging ? 'drop-active' : 'border-gray-300 hover:border-brand-400 bg-white', hasItems ? 'py-5' : 'py-12 sm:py-16']">
        <input type="file" class="sr-only" multiple accept="image/*,.heic,.heif,.avif" x-on:change="onPick($event)" aria-label="Choose images">
        <div class="flex flex-col items-center gap-2 px-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-purple-500 text-white flex items-center justify-center shadow-lg shadow-brand-500/30" x-show="!hasItems">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z"/></svg>
            </div>
            <p class="font-bold text-gray-800" :class="hasItems ? 'text-sm' : 'text-lg'">
                <span x-show="!hasItems">Drop images here, or <span class="text-brand-600 underline decoration-2 underline-offset-2">browse</span></span>
                <span x-show="hasItems" class="text-brand-600">+ Add more images</span>
            </p>
            <p class="text-xs text-gray-400" x-show="!hasItems">JPG · PNG · WebP · AVIF · GIF · BMP · HEIC &nbsp;•&nbsp; up to 100 files &nbsp;•&nbsp; paste with Ctrl/⌘+V</p>
        </div>
    </label>
    <p x-show="notice" x-text="notice" class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2" role="status"></p>

    {{-- Settings --}}
    <div class="mt-4 bg-white rounded-2xl border border-gray-200/70 shadow-sm p-4 sm:p-5 space-y-5">

        {{-- Format --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Output format</span>
                <span class="text-[11px] text-gray-400">Change the extension & compress at once</span>
            </div>
            <div class="grid grid-cols-5 gap-1.5" role="radiogroup" aria-label="Output format">
                <template x-for="f in [['auto','Keep'],['jpeg','JPG'],['webp','WebP'],['avif','AVIF'],['png','PNG']]" :key="f[0]">
                    <button type="button" role="radio" :aria-checked="settings.format === f[0]"
                            x-on:click="setFormat(f[0])"
                            :disabled="f[0] !== 'auto' && support[f[0]] === false"
                            :title="support[f[0]] === false ? 'Not supported by this browser' : ''"
                            :class="settings.format === f[0] ? 'bg-brand-600 text-white shadow-md shadow-brand-500/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                            class="py-2 rounded-xl text-xs sm:text-sm font-bold transition-all disabled:opacity-40 disabled:cursor-not-allowed">
                        <span x-text="f[1]"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Quality --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Quality</span>
                <span class="text-xs font-semibold text-brand-700 bg-brand-50 rounded-full px-2.5 py-0.5"><span x-text="settings.quality + '%'"></span> · <span x-text="qualityLabel"></span></span>
            </div>
            <input type="range" min="10" max="100" step="1" x-model.number="settings.quality" x-on:input="onSettingsChanged()"
                   :disabled="settings.targetOn && settings.format !== 'png'" aria-label="Quality"
                   class="w-full disabled:opacity-40"
                   :style="`background: linear-gradient(to right, #6366f1 ${(settings.quality-10)/0.9}%, #e5e7eb ${(settings.quality-10)/0.9}%); border-radius: 9999px;`">
            <div class="flex gap-1.5 mt-3">
                <template x-for="p in [['small','Smallest'],['balanced','Balanced'],['quality','High quality']]" :key="p[0]">
                    <button type="button" x-on:click="applyPreset(p[0])"
                            :class="preset === p[0] ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-gray-200 text-gray-500 hover:border-gray-300'"
                            class="flex-1 text-xs font-semibold border rounded-lg py-1.5 transition-colors" x-text="p[1]"></button>
                </template>
            </div>
        </div>

        {{-- Resize + advanced --}}
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-bold uppercase tracking-wide text-gray-500 block mb-2" for="studio-maxdim">Max dimension</label>
                <select id="studio-maxdim" x-model.number="settings.maxDim" x-on:change="onSettingsChanged()"
                        class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm font-medium py-2 px-3 border focus:ring-2 focus:ring-brand-400 outline-none">
                    <option value="0">Original size</option>
                    <option value="3840">4K · 3840 px</option>
                    <option value="2560">2560 px</option>
                    <option value="1920">Full HD · 1920 px</option>
                    <option value="1280">1280 px</option>
                    <option value="1080">1080 px (social)</option>
                    <option value="800">800 px</option>
                    <option value="480">480 px (thumbnail)</option>
                </select>
            </div>
            <div class="flex sm:items-end">
                <button type="button" x-on:click="showAdvanced = !showAdvanced"
                        class="text-xs font-semibold text-gray-500 hover:text-brand-600 flex items-center gap-1 transition-colors">
                    <svg class="w-3.5 h-3.5 transition-transform" :class="showAdvanced && 'rotate-90'" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    Advanced options
                </button>
            </div>
        </div>

        <div x-show="showAdvanced" x-collapse x-cloak class="grid sm:grid-cols-2 gap-4 pt-1">
            <div>
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                    <input type="checkbox" x-model="settings.targetOn" x-on:change="onSettingsChanged()" class="rounded text-brand-600 focus:ring-brand-400">
                    Target file size
                </label>
                <div class="flex items-center gap-2 mt-2" x-show="settings.targetOn">
                    <input type="number" min="5" max="20000" x-model.number="settings.targetKB" x-on:input.debounce.300ms="onSettingsChanged()"
                           class="w-24 rounded-lg border border-gray-200 bg-gray-50 text-sm py-1.5 px-2 outline-none focus:ring-2 focus:ring-brand-400" aria-label="Target size in KB">
                    <span class="text-xs text-gray-500">KB per image (JPG / WebP / AVIF)</span>
                </div>
            </div>
            <div>
                <label class="text-sm font-semibold text-gray-700 block" for="studio-bg">Background for transparent → JPG</label>
                <input id="studio-bg" type="color" x-model="settings.bg" x-on:change="onSettingsChanged()" class="mt-2 h-8 w-14 rounded-md border border-gray-200 cursor-pointer p-0.5 bg-white">
            </div>
        </div>
    </div>

    {{-- Results --}}
    <div x-show="hasItems" x-transition class="mt-4">
        {{-- Summary bar --}}
        <div class="rounded-2xl bg-gradient-to-r from-brand-600 to-purple-600 text-white p-4 sm:p-5 shadow-lg shadow-brand-500/20">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/70 font-bold">Total saved</p>
                    <p class="text-2xl sm:text-3xl font-extrabold leading-tight">
                        <span x-text="fmt(totalSaved)"></span>
                        <span class="text-base font-bold text-white/80" x-show="doneItems.length" x-text="'(' + totalPct + '%)'"></span>
                    </p>
                    <p class="text-xs text-white/70" x-text="doneItems.length + ' of ' + items.length + ' done · ' + fmt(totalOrig) + ' → ' + fmt(totalOut)"></p>
                </div>
                <div class="flex gap-2">
                    <button type="button" x-on:click="clearAll()" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-sm font-semibold transition-colors">Clear</button>
                    <button type="button" x-on:click="downloadAll()" :disabled="!doneItems.length || zipping"
                            class="px-4 py-2 rounded-xl bg-white text-brand-700 text-sm font-bold hover:bg-brand-50 transition-colors disabled:opacity-50 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        <span x-text="zipping ? 'Zipping…' : (doneItems.length > 1 ? 'Download all (ZIP)' : 'Download')"></span>
                    </button>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full bg-white/20 overflow-hidden" x-show="busy" role="progressbar" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full bg-white rounded-full transition-all duration-300" :style="`width:${progress}%`"></div>
            </div>
        </div>

        {{-- List --}}
        <ul class="mt-3 space-y-2" aria-live="polite">
            <template x-for="it in items" :key="it.id">
                <li class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-3 flex items-center gap-3 animate-scale-in">
                    <button type="button" x-on:click="it.status === 'done' && openCompare(it)" :disabled="it.status !== 'done'"
                            class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0 ring-1 ring-gray-200 group" :aria-label="'Compare ' + it.name">
                        <img x-show="it.thumb" :src="it.thumb" alt="" class="w-full h-full object-cover" decoding="async">
                        <div x-show="it.status === 'queued' || it.status === 'working'" class="absolute inset-0 bg-white/60 flex items-center justify-center">
                            <svg class="w-5 h-5 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        </div>
                        <div x-show="it.status === 'done'" class="absolute inset-0 bg-black/0 group-hover:bg-black/30 flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5 text-white opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                    </button>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-800 truncate" x-text="it.status === 'done' ? it.outName : it.name" :title="it.name"></p>
                        <template x-if="it.status === 'done'">
                            <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-x-1.5 gap-y-0.5 flex-wrap">
                                <span x-text="fmt(it.origSize)"></span>
                                <span class="text-gray-300">→</span>
                                <strong class="text-gray-800" x-text="fmt(it.outSize)"></strong>
                                <span class="hidden sm:inline text-gray-300">·</span>
                                <span class="hidden sm:inline" x-text="it.width + '×' + it.height"></span>
                                <span x-show="it.kept" class="text-[10px] font-bold uppercase text-gray-500 bg-gray-100 rounded px-1.5 py-0.5">already optimal</span>
                            </p>
                        </template>
                        <p x-show="it.status === 'queued' || it.status === 'working'" class="text-xs text-gray-400 mt-0.5">Compressing…</p>
                        <p x-show="it.status === 'error'" class="text-xs text-red-600 mt-0.5" x-text="it.error"></p>
                    </div>

                    <span x-show="it.status === 'done'"
                          :class="saved(it) > 0 ? 'bg-accent-100 text-accent-700' : 'bg-gray-100 text-gray-500'"
                          class="text-xs font-extrabold rounded-full px-2.5 py-1 flex-shrink-0"
                          x-text="saved(it) > 0 ? '−' + saved(it) + '%' : (saved(it) < 0 ? '+' + Math.abs(saved(it)) + '%' : '0%')"></span>

                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button type="button" x-show="it.status === 'done'" x-on:click="dl(it)" class="p-2 rounded-lg text-brand-600 hover:bg-brand-50 transition-colors" :aria-label="'Download ' + it.outName" title="Download">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        </button>
                        <button type="button" x-show="it.status === 'error'" x-on:click="retry(it)" class="p-2 rounded-lg text-amber-600 hover:bg-amber-50" title="Retry" aria-label="Retry">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356M2.985 19.644v-4.992h4.992m10.954-3.432A8.25 8.25 0 005.1 8.4M5.07 14.78A8.25 8.25 0 0018.9 15.6"/></svg>
                        </button>
                        <button type="button" x-on:click="remove(it)" class="p-2 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50 transition-colors" :aria-label="'Remove ' + it.name" title="Remove">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </li>
            </template>
        </ul>
    </div>

    {{-- Before / after modal --}}
    <div x-show="compareItem" x-cloak x-transition.opacity
         class="fixed inset-0 z-[100] bg-gray-950/80 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
         x-on:click.self="closeCompare()" role="dialog" aria-modal="true" aria-label="Before and after comparison">
        <template x-if="compareItem">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-gray-800 truncate" x-text="compareItem.outName"></p>
                        <p class="text-xs text-gray-500"><span x-text="fmt(compareItem.origSize)"></span> → <strong x-text="fmt(compareItem.outSize)"></strong> (<span x-text="saved(compareItem) + '% smaller'"></span>)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" x-on:click="dl(compareItem)" class="px-3 py-1.5 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold">Download</button>
                        <button type="button" x-on:click="closeCompare()" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-500" aria-label="Close">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>
                <div class="relative select-none touch-none bg-[conic-gradient(#e5e7eb_25%,#f9fafb_0_50%,#e5e7eb_0_75%,#f9fafb_0)] bg-[length:20px_20px] cursor-ew-resize"
                     x-on:pointerdown.prevent="dragSlider($event)">
                    <img :src="compareItem.outUrl" alt="Compressed" class="block w-full max-h-[70vh] object-contain mx-auto" draggable="false">
                    <img :src="compareItem.origUrl" alt="Original" draggable="false"
                         class="absolute inset-0 w-full h-full object-contain" :style="`clip-path: inset(0 ${100 - sliderPos}% 0 0)`">
                    <div class="absolute top-0 bottom-0 w-0.5 bg-white shadow-[0_0_0_1px_rgba(0,0,0,.15)]" :style="`left:${sliderPos}%`">
                        <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-9 h-9 rounded-full bg-white shadow-lg flex items-center justify-center text-brand-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3M16 9l4 3-4 3"/></svg>
                        </div>
                    </div>
                    <span class="absolute left-3 top-3 text-[11px] font-bold bg-black/60 text-white rounded-full px-2.5 py-1">Original · <span x-text="fmt(compareItem.origSize)"></span></span>
                    <span class="absolute right-3 top-3 text-[11px] font-bold bg-brand-600/90 text-white rounded-full px-2.5 py-1">Compressed · <span x-text="fmt(compareItem.outSize)"></span></span>
                </div>
            </div>
        </template>
    </div>

    {{-- Page-wide drop hint --}}
    <div x-show="dragging" x-cloak x-transition.opacity class="fixed inset-0 z-[90] bg-brand-600/20 backdrop-blur-[2px] pointer-events-none flex items-center justify-center">
        <div class="bg-white rounded-3xl shadow-2xl px-8 py-6 text-center border-2 border-dashed border-brand-500">
            <p class="text-lg font-extrabold text-brand-700">Drop to compress</p>
            <p class="text-xs text-gray-500">Processed locally — nothing is uploaded</p>
        </div>
    </div>
</div>
