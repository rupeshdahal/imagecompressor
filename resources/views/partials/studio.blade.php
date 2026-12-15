{{-- CompresslyPro Studio: client-side compress / convert / resize / crop / adjust / watermark.
     Usage: @include('partials.studio', ['tab' => 'export', 'url' => false]) --}}
@php
    $studioCfg = ['tab' => $tab ?? 'export', 'url' => !empty($url), 'format' => $format ?? 'auto', 'resize' => $resize ?? 'none', 'wm' => $wm ?? 'none'];
@endphp
<style>
    [x-cloak] { display: none !important; }
    .cp-range { -webkit-appearance: none; appearance: none; width: 100%; height: 8px; border-radius: 9999px; outline: none; cursor: pointer; }
    .cp-range:disabled { opacity: .4; cursor: not-allowed; }
    .cp-range::-webkit-slider-thumb { -webkit-appearance: none; width: 22px; height: 22px; border-radius: 50%; background: #fff; border: 3px solid #6366f1; box-shadow: 0 2px 8px rgba(99,102,241,.4); transition: transform .15s; }
    .cp-range::-webkit-slider-thumb:hover { transform: scale(1.15); }
    .cp-range::-moz-range-thumb { width: 18px; height: 18px; border-radius: 50%; background: #fff; border: 3px solid #6366f1; }
    .cp-checker { background-color: #f3f4f6; background-image: conic-gradient(#e5e7eb 25%, transparent 0 50%, #e5e7eb 0 75%, transparent 0); background-size: 18px 18px; }
</style>
@include('partials.tool-touch')

<div class="cp-tool" x-data="studio({{ Illuminate\Support\Js::from($studioCfg) }})" x-init="initStudio()"
     x-on:dragover.window.prevent="if (isActive()) dragging = true"
     x-on:dragleave.window.prevent="if (!$event.relatedTarget) dragging = false"
     x-on:drop.window.prevent="if (isActive()) onDrop($event); dragging = false"
     x-on:keydown.escape.window="closeCompare()">

    {{-- Privacy strip --}}
    <div class="flex items-center justify-center gap-2 text-xs text-gray-500 mb-3">
        <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        <span><strong class="text-gray-700">100% private.</strong> Everything runs in your browser — files are never uploaded.</span>
    </div>

    {{-- Drop zone --}}
    <label class="block cursor-pointer rounded-3xl border-2 border-dashed transition-all duration-200 text-center"
           :class="[dragging ? 'drop-active' : 'border-gray-300 hover:border-brand-400 bg-white', hasItems ? 'py-4' : 'py-12 sm:py-16']">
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

    {{-- Add from URL --}}
    <div class="mt-2 text-center" x-show="!showUrl && !hasItems"><button type="button" x-on:click="showUrl = true" class="text-xs font-semibold text-gray-500 hover:text-brand-600">or add from a web link</button></div>
    <form x-show="showUrl" x-cloak x-on:submit.prevent="addFromUrl()" class="mt-2 flex gap-2">
        <input type="url" x-model="urlValue" placeholder="https://example.com/photo.jpg" aria-label="Image URL"
               class="flex-1 min-w-0 rounded-xl border border-gray-200 bg-white text-sm py-2.5 px-3 outline-none focus:ring-2 focus:ring-brand-400">
        <button type="submit" :disabled="urlBusy || !urlValue" class="px-4 rounded-xl bg-gray-900 text-white text-sm font-bold disabled:opacity-40" x-text="urlBusy ? 'Fetching…' : 'Add'"></button>
    </form>
    <p x-show="notice" x-text="notice" class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2" role="status"></p>

    {{-- Live preview --}}
    <div x-show="selected" x-cloak class="mt-4 bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden max-sm:sticky max-sm:top-[60px] z-20">
        <div class="relative cp-checker flex items-center justify-center min-h-[140px] sm:min-h-[220px] max-h-[27vh] sm:max-h-[460px] overflow-hidden select-none">
            <img :src="preview.showOriginal ? preview.origUrl : preview.url" x-show="preview.url || preview.showOriginal" alt="Live preview"
                 class="max-w-full max-h-[27vh] sm:max-h-[460px] object-contain transition-opacity duration-150" :class="preview.busy && 'opacity-70'" draggable="false">
            <div x-show="!preview.url && !preview.showOriginal" class="text-sm text-gray-400 py-16">Rendering preview…</div>
            <div x-show="preview.busy" class="absolute top-3 right-3 bg-white/90 rounded-full px-2.5 py-1 text-[11px] font-semibold text-brand-700 flex items-center gap-1.5 shadow">
                <svg class="w-3.5 h-3.5 animate-spin" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                Updating
            </div>
            <span class="absolute left-3 top-3 text-[11px] font-bold rounded-full px-2.5 py-1 text-white" :class="preview.showOriginal ? 'bg-black/60' : 'bg-brand-600/90'" x-text="preview.showOriginal ? 'Original' : 'Live preview'"></span>
        </div>
        <div class="flex items-center justify-between gap-2 px-3 py-2.5 border-t border-gray-100 text-xs">
            <div class="min-w-0 flex-1 text-gray-500 max-sm:hidden sm:truncate">
                <span class="font-semibold text-gray-700" x-text="selected && selected.name"></span>
                <span x-show="selected && selected.origW"> · <span x-text="selected?.origW + '×' + selected?.origH"></span> → <strong class="text-gray-800" x-text="preview.w + '×' + preview.h"></strong></span>
                <span x-show="selected && selected.status === 'done'"> · <span x-text="fmt(selected?.origSize)"></span> → <strong class="text-gray-800" x-text="fmt(selected?.outSize)"></strong></span>
            </div>
            <div class="flex gap-1.5 flex-shrink-0 max-sm:w-full max-sm:[&>button]:flex-1">
                <button type="button" x-on:pointerdown="toggleOriginal(true)" x-on:pointerup="toggleOriginal(false)" x-on:pointerleave="toggleOriginal(false)"
                        class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 font-semibold text-gray-700 touch-none">Hold: original</button>
                <button type="button" x-on:click="selected && selected.status === 'done' && openCompare(selected)" :disabled="!selected || selected.status !== 'done'"
                        class="px-2.5 py-1.5 rounded-lg bg-brand-50 hover:bg-brand-100 font-semibold text-brand-700 disabled:opacity-40">Compare</button>
            </div>
        </div>
    </div>

    {{-- Advanced controls --}}
    <div class="mt-4 bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
        <div class="flex items-center border-b border-gray-100">
            <div class="flex overflow-x-auto flex-1 cp-tabs" role="tablist">
                <template x-for="t in [['export','Export'],['resize','Resize'],['crop','Crop & rotate'],['adjust','Adjust'],['watermark','Watermark']]" :key="t[0]">
                    <button type="button" role="tab" :aria-selected="tab === t[0]" x-on:click="tab = t[0]; $el.scrollIntoView({ inline: 'center', block: 'nearest', behavior: 'smooth' })"
                            :class="tab === t[0] ? 'text-brand-700 border-brand-600' : 'text-gray-500 border-transparent hover:text-gray-700'"
                            class="px-3.5 py-3 text-xs sm:text-sm font-bold border-b-2 whitespace-nowrap transition-colors" x-text="t[1]"></button>
                </template>
            </div>
            <button type="button" x-show="editCount > 0" x-on:click="resetAll()" class="mx-2 px-2 text-[11px] font-semibold text-gray-500 hover:text-red-500 whitespace-nowrap">Reset edits (<span x-text="editCount"></span>)</button>
        </div>

        <div class="p-4 sm:p-5">

            {{-- EXPORT --}}
            <div x-show="tab === 'export'" class="space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Output format</span>
                        <span class="text-[11px] text-gray-400">Changes the file extension too</span>
                    </div>
                    <div class="grid grid-cols-5 gap-1.5" role="radiogroup" aria-label="Output format">
                        <template x-for="f in [['auto','Keep'],['jpeg','JPG'],['webp','WebP'],['avif','AVIF'],['png','PNG']]" :key="f[0]">
                            <button type="button" role="radio" :aria-checked="settings.format === f[0]" x-on:click="setFormat(f[0])"
                                    :disabled="f[0] !== 'auto' && support[f[0]] === false" :title="support[f[0]] === false ? 'Not supported by this browser' : ''"
                                    :class="settings.format === f[0] ? 'bg-brand-600 text-white shadow-md shadow-brand-500/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                    class="py-2 rounded-xl text-xs sm:text-sm font-bold transition-all disabled:opacity-40 disabled:cursor-not-allowed" x-text="f[1]"></button>
                        </template>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Quality</span>
                        <span class="text-xs font-semibold text-brand-700 bg-brand-50 rounded-full px-2.5 py-0.5"><span x-text="settings.quality + '%'"></span> · <span x-text="qualityLabel"></span></span>
                    </div>
                    <input type="range" class="cp-range" min="10" max="100" x-model.number="settings.quality" x-on:input="onSettingsChanged()" :disabled="settings.targetOn && settings.format !== 'png'" :style="track(settings.quality, 10, 100)" aria-label="Quality">
                    <div class="flex gap-1.5 mt-3">
                        <template x-for="p in [['small','Smallest'],['balanced','Balanced'],['quality','High quality']]" :key="p[0]">
                            <button type="button" x-on:click="applyPreset(p[0])" :class="preset === p[0] ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-gray-200 text-gray-500 hover:border-gray-300'"
                                    class="flex-1 text-xs font-semibold border rounded-lg py-1.5 transition-colors" x-text="p[1]"></button>
                        </template>
                    </div>
                </div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-gray-700 cursor-pointer">
                            <input type="checkbox" x-model="settings.targetOn" x-on:change="onSettingsChanged()" class="rounded text-brand-600"> Target file size
                        </label>
                        <div class="flex items-center gap-2 mt-2" x-show="settings.targetOn">
                            <input type="number" min="5" max="20000" x-model.number="settings.targetKB" x-on:input.debounce.300ms="onSettingsChanged()" class="w-24 rounded-lg border border-gray-200 bg-gray-50 text-sm py-1.5 px-2 outline-none focus:ring-2 focus:ring-brand-400" aria-label="Target size in KB">
                            <span class="text-xs text-gray-500">KB per image (JPG / WebP / AVIF)</span>
                        </div>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 block" for="studio-bg">Background (transparent → JPG, letterbox)</label>
                        <input id="studio-bg" type="color" x-model="settings.bg" x-on:input="onSettingsChanged()" class="mt-2 h-8 w-14 rounded-md border border-gray-200 cursor-pointer p-0.5 bg-white">
                    </div>
                </div>
            </div>

            {{-- RESIZE --}}
            <div x-show="tab === 'resize'" x-cloak class="space-y-4">
                <div class="grid grid-cols-4 gap-1.5">
                    <template x-for="m in [['none','Original'],['percent','Percent'],['box','Fit in box'],['exact','Exact']]" :key="m[0]">
                        <button type="button" x-on:click="setResizeMode(m[0])" :class="settings.resize.mode === m[0] ? 'bg-brand-600 text-white shadow-md shadow-brand-500/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="py-2 rounded-xl text-xs sm:text-sm font-bold transition-all" x-text="m[1]"></button>
                    </template>
                </div>
                <div x-show="settings.resize.mode === 'percent'">
                    <div class="flex justify-between mb-2"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Scale</span><span class="text-xs font-semibold text-brand-700" x-text="settings.resize.percent + '%'"></span></div>
                    <input type="range" class="cp-range" min="5" max="200" x-model.number="settings.resize.percent" x-on:input="onSettingsChanged()" :style="track(settings.resize.percent, 5, 200)" aria-label="Scale percent">
                </div>
                <div x-show="settings.resize.mode === 'box'" class="space-y-3">
                    <p class="text-xs text-gray-500">Shrinks the image to fit inside this box, keeping its proportions. Leave a side at 0 to ignore it.</p>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="p in [3840,2560,1920,1280,1080,800,480]" :key="p">
                            <button type="button" x-on:click="settings.resize.w = p; settings.resize.h = p; onSettingsChanged()" class="px-2.5 py-1 rounded-lg border border-gray-200 text-xs font-semibold text-gray-600 hover:border-brand-400 hover:text-brand-700" x-text="p + ' px'"></button>
                        </template>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="text-xs font-semibold text-gray-600">Max width<input type="number" min="0" x-model.number="settings.resize.w" x-on:input.debounce.200ms="onSettingsChanged()" class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm py-2 px-3 outline-none focus:ring-2 focus:ring-brand-400"></label>
                        <label class="text-xs font-semibold text-gray-600">Max height<input type="number" min="0" x-model.number="settings.resize.h" x-on:input.debounce.200ms="onSettingsChanged()" class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm py-2 px-3 outline-none focus:ring-2 focus:ring-brand-400"></label>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="settings.resize.noUpscale" x-on:change="onSettingsChanged()" class="rounded text-brand-600"> Never enlarge small images</label>
                </div>
                <div x-show="settings.resize.mode === 'exact'" class="space-y-3">
                    <div class="grid grid-cols-2 gap-3">
                        <label class="text-xs font-semibold text-gray-600">Width (px)<input type="number" min="1" x-model.number="settings.resize.w" x-on:input.debounce.200ms="onSizeInput('w')" class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm py-2 px-3 outline-none focus:ring-2 focus:ring-brand-400"></label>
                        <label class="text-xs font-semibold text-gray-600">Height (px)<input type="number" min="1" x-model.number="settings.resize.h" x-on:input.debounce.200ms="onSizeInput('h')" class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm py-2 px-3 outline-none focus:ring-2 focus:ring-brand-400"></label>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="settings.resize.lock" class="rounded text-brand-600"> Lock aspect ratio</label>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wide text-gray-500">When the shape differs</span>
                        <div class="grid grid-cols-3 gap-1.5 mt-2">
                            <template x-for="f in [['stretch','Stretch'],['cover','Fill & crop'],['contain','Fit & pad']]" :key="f[0]">
                                <button type="button" x-on:click="settings.resize.fit = f[0]; onSettingsChanged()" :class="settings.resize.fit === f[0] ? 'border-brand-500 bg-brand-50 text-brand-700' : 'border-gray-200 text-gray-500'" class="text-xs font-semibold border rounded-lg py-1.5" x-text="f[1]"></button>
                            </template>
                        </div>
                        <label x-show="settings.resize.fit === 'contain'" class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer mt-2"><input type="checkbox" x-model="settings.resize.fillBg" x-on:change="onSettingsChanged()" class="rounded text-brand-600"> Fill padding with the background colour (Export tab)</label>
                    </div>
                </div>
            </div>

            {{-- CROP & ROTATE --}}
            <div x-show="tab === 'crop'" x-cloak class="space-y-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Crop shape</span>
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        <template x-for="a in [['none','Free'],['1:1','1:1'],['4:3','4:3'],['3:2','3:2'],['16:9','16:9'],['4:5','4:5'],['9:16','9:16'],['custom','Custom']]" :key="a[0]">
                            <button type="button" x-on:click="settings.crop.aspect = a[0]; onSettingsChanged()" :class="settings.crop.aspect === a[0] ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors" x-text="a[1]"></button>
                        </template>
                    </div>
                    <div x-show="settings.crop.aspect === 'custom'" class="flex items-center gap-2 mt-2">
                        <input type="number" min="1" x-model.number="settings.crop.rw" x-on:input.debounce.200ms="onSettingsChanged()" class="w-20 rounded-lg border border-gray-200 bg-gray-50 text-sm py-1.5 px-2" aria-label="Ratio width"> <span class="text-gray-400">:</span>
                        <input type="number" min="1" x-model.number="settings.crop.rh" x-on:input.debounce.200ms="onSettingsChanged()" class="w-20 rounded-lg border border-gray-200 bg-gray-50 text-sm py-1.5 px-2" aria-label="Ratio height">
                    </div>
                    <label x-show="settings.crop.aspect !== 'none'" class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer mt-2"><input type="checkbox" x-model="settings.crop.swapAspect" x-on:change="onSettingsChanged()" class="rounded text-brand-600"> Swap landscape / portrait</label>
                </div>
                <div class="grid sm:grid-cols-3 gap-4">
                    <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Zoom</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.crop.zoom.toFixed(2) + '×'"></span></div>
                        <input type="range" class="cp-range" min="1" max="4" step="0.01" x-model.number="settings.crop.zoom" x-on:input="onSettingsChanged()" :style="track(settings.crop.zoom, 1, 4)" aria-label="Zoom"></div>
                    <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Move ←→</span><span class="text-xs text-brand-700 font-semibold" x-text="Math.round(settings.crop.x * 100) + '%'"></span></div>
                        <input type="range" class="cp-range" min="0" max="1" step="0.01" x-model.number="settings.crop.x" x-on:input="onSettingsChanged()" :style="track(settings.crop.x, 0, 1)" aria-label="Crop horizontal position"></div>
                    <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Move ↑↓</span><span class="text-xs text-brand-700 font-semibold" x-text="Math.round(settings.crop.y * 100) + '%'"></span></div>
                        <input type="range" class="cp-range" min="0" max="1" step="0.01" x-model.number="settings.crop.y" x-on:input="onSettingsChanged()" :style="track(settings.crop.y, 0, 1)" aria-label="Crop vertical position"></div>
                </div>
                <div class="flex flex-wrap gap-2 items-center">
                    <button type="button" x-on:click="rotate(-1)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700">⟲ Rotate left</button>
                    <button type="button" x-on:click="rotate(1)" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700">⟳ Rotate right</button>
                    <button type="button" x-on:click="flip('flipH')" :class="settings.flipH && 'ring-2 ring-brand-500'" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700">⇋ Flip horizontal</button>
                    <button type="button" x-on:click="flip('flipV')" :class="settings.flipV && 'ring-2 ring-brand-500'" class="px-3 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-bold text-gray-700">⇅ Flip vertical</button>
                    <button type="button" x-on:click="resetCrop()" class="ml-auto text-xs font-semibold text-gray-400 hover:text-red-500">Reset</button>
                </div>
            </div>

            {{-- ADJUST --}}
            <div x-show="tab === 'adjust'" x-cloak class="space-y-4">
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="p in [['Original',{brightness:100,contrast:100,saturation:100,grayscale:0,sepia:0,blur:0,sharpen:0}],['B&W',{brightness:100,contrast:115,saturation:100,grayscale:100,sepia:0,blur:0,sharpen:0}],['Vivid',{brightness:102,contrast:112,saturation:140,grayscale:0,sepia:0,blur:0,sharpen:20}],['Vintage',{brightness:105,contrast:92,saturation:85,grayscale:0,sepia:45,blur:0,sharpen:0}],['Soft',{brightness:106,contrast:92,saturation:105,grayscale:0,sepia:0,blur:1.5,sharpen:0}],['Crisp',{brightness:100,contrast:108,saturation:105,grayscale:0,sepia:0,blur:0,sharpen:60}]]" :key="p[0]">
                        <button type="button" x-on:click="Object.assign(settings.adjust, p[1]); onSettingsChanged()" class="px-3 py-1.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-600 hover:border-brand-400 hover:text-brand-700" x-text="p[0]"></button>
                    </template>
                </div>
                <div class="grid sm:grid-cols-2 gap-x-6 gap-y-4">
                    <template x-for="s in [['brightness','Brightness',0,200,1],['contrast','Contrast',0,200,1],['saturation','Saturation',0,200,1],['grayscale','Grayscale',0,100,1],['sepia','Sepia',0,100,1],['blur','Blur',0,10,0.1],['sharpen','Sharpen',0,100,1]]" :key="s[0]">
                        <div>
                            <div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500" x-text="s[1]"></span><span class="text-xs text-brand-700 font-semibold" x-text="settings.adjust[s[0]]"></span></div>
                            <input type="range" class="cp-range" :min="s[2]" :max="s[3]" :step="s[4]" x-model.number="settings.adjust[s[0]]" x-on:input="onSettingsChanged()" :disabled="s[0] === 'blur' && support.blur === false" :style="track(settings.adjust[s[0]], s[2], s[3])" :aria-label="s[1]">
                        </div>
                    </template>
                </div>
                <div class="flex items-center justify-between text-[11px] text-gray-400"><span x-show="support.blur === false">Blur isn't supported by this browser.</span><button type="button" x-on:click="resetAdjust()" class="ml-auto font-semibold hover:text-red-500">Reset adjustments</button></div>
            </div>

            {{-- WATERMARK --}}
            <div x-show="tab === 'watermark'" x-cloak class="space-y-4">
                <div class="grid grid-cols-3 gap-1.5">
                    <template x-for="t in [['none','None'],['text','Text'],['image','Logo']]" :key="t[0]">
                        <button type="button" x-on:click="settings.watermark.type = t[0]; onSettingsChanged()" :class="settings.watermark.type === t[0] ? 'bg-brand-600 text-white shadow-md shadow-brand-500/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="py-2 rounded-xl text-xs sm:text-sm font-bold" x-text="t[1]"></button>
                    </template>
                </div>

                <div x-show="settings.watermark.type === 'text'" class="space-y-3">
                    <input type="text" maxlength="80" x-model="settings.watermark.text" x-on:input.debounce.120ms="onSettingsChanged()" placeholder="Watermark text" aria-label="Watermark text" class="w-full rounded-xl border border-gray-200 bg-gray-50 text-sm py-2.5 px-3 outline-none focus:ring-2 focus:ring-brand-400">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
                        <label class="text-xs font-semibold text-gray-600 col-span-2 sm:col-span-1">Font
                            <select x-model="settings.watermark.font" x-on:change="onSettingsChanged()" class="mt-1 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm py-2 px-2">
                                <option>Arial</option><option>Georgia</option><option>Impact</option><option>Courier New</option><option>Verdana</option><option>Times New Roman</option><option>Trebuchet MS</option>
                            </select></label>
                        <label class="text-xs font-semibold text-gray-600">Colour<input type="color" x-model="settings.watermark.color" x-on:input="onSettingsChanged()" class="mt-1 block h-9 w-full rounded-lg border border-gray-200 p-0.5 bg-white cursor-pointer"></label>
                        <div class="col-span-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-gray-700 pb-2">
                            <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" x-model="settings.watermark.bold" x-on:change="onSettingsChanged()" class="rounded text-brand-600">Bold</label>
                            <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" x-model="settings.watermark.italic" x-on:change="onSettingsChanged()" class="rounded text-brand-600">Italic</label>
                            <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" x-model="settings.watermark.shadow" x-on:change="onSettingsChanged()" class="rounded text-brand-600">Shadow</label>
                        </div>
                    </div>
                    <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Text size</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.watermark.size + '% of width'"></span></div>
                        <input type="range" class="cp-range" min="2" max="30" x-model.number="settings.watermark.size" x-on:input="onSettingsChanged()" :style="track(settings.watermark.size, 2, 30)" aria-label="Text size"></div>
                </div>

                <div x-show="settings.watermark.type === 'image'" class="space-y-3">
                    <label class="flex items-center justify-between gap-3 border-2 border-dashed border-gray-300 hover:border-brand-400 rounded-xl px-4 py-3 cursor-pointer">
                        <span class="text-sm text-gray-600 truncate" x-text="logoName || 'Choose a logo (PNG with transparency works best)'"></span>
                        <span class="text-xs font-bold text-brand-600 flex-shrink-0">Browse</span>
                        <input type="file" accept="image/*" class="sr-only" x-on:change="pickLogo($event)" aria-label="Logo image">
                    </label>
                    <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Logo size</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.watermark.logoSize + '% of width'"></span></div>
                        <input type="range" class="cp-range" min="4" max="80" x-model.number="settings.watermark.logoSize" x-on:input="onSettingsChanged()" :style="track(settings.watermark.logoSize, 4, 80)" aria-label="Logo size"></div>
                </div>

                <div x-show="settings.watermark.type !== 'none'" class="grid sm:grid-cols-2 gap-x-6 gap-y-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Position</span>
                        <div class="grid grid-cols-3 gap-1 mt-2 w-36" :class="settings.watermark.tile && 'opacity-40 pointer-events-none'">
                            <template x-for="p in ['tl','tc','tr','ml','mc','mr','bl','bc','br']" :key="p">
                                <button type="button" x-on:click="settings.watermark.pos = p; onSettingsChanged()" :aria-label="'Position ' + p" :class="settings.watermark.pos === p ? 'bg-brand-600' : 'bg-gray-200 hover:bg-gray-300'" class="h-9 rounded-lg transition-colors"></button>
                            </template>
                        </div>
                        <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer mt-3"><input type="checkbox" x-model="settings.watermark.tile" x-on:change="onSettingsChanged()" class="rounded text-brand-600"> Repeat across the image</label>
                    </div>
                    <div class="space-y-4">
                        <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Opacity</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.watermark.opacity + '%'"></span></div>
                            <input type="range" class="cp-range" min="5" max="100" x-model.number="settings.watermark.opacity" x-on:input="onSettingsChanged()" :style="track(settings.watermark.opacity, 5, 100)" aria-label="Opacity"></div>
                        <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Rotation</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.watermark.rotate + '°'"></span></div>
                            <input type="range" class="cp-range" min="-90" max="90" x-model.number="settings.watermark.rotate" x-on:input="onSettingsChanged()" :style="track(settings.watermark.rotate, -90, 90)" aria-label="Rotation"></div>
                        <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Margin</span><span class="text-xs text-brand-700 font-semibold" x-text="settings.watermark.margin + '%'"></span></div>
                            <input type="range" class="cp-range" min="0" max="15" x-model.number="settings.watermark.margin" x-on:input="onSettingsChanged()" :style="track(settings.watermark.margin, 0, 15)" aria-label="Margin"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Results --}}
    <div x-show="hasItems" x-cloak x-transition class="mt-4">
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

        <ul class="mt-3 space-y-2" aria-live="polite">
            <template x-for="it in items" :key="it.id">
                <li class="bg-white rounded-2xl border shadow-sm p-3 flex items-center gap-3 animate-scale-in transition-colors" :class="selectedId === it.id ? 'border-brand-400 ring-1 ring-brand-300' : 'border-gray-200/70'">
                    <button type="button" x-on:click="select(it.id)" class="relative w-14 h-14 sm:w-16 sm:h-16 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0 ring-1 ring-gray-200" :aria-label="'Preview ' + it.name" :aria-pressed="selectedId === it.id">
                        <img x-show="it.thumb" :src="it.thumb" alt="" class="w-full h-full object-cover" decoding="async">
                        <div x-show="it.status === 'queued' || it.status === 'working'" class="absolute inset-0 bg-white/60 flex items-center justify-center">
                            <svg class="w-5 h-5 animate-spin text-brand-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                        </div>
                    </button>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-800 truncate" x-text="it.status === 'done' ? it.outName : it.name" :title="it.name"></p>
                        <template x-if="it.status === 'done'">
                            <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-x-1.5 gap-y-0.5 flex-wrap">
                                <span x-text="fmt(it.origSize)"></span><span class="text-gray-300">→</span><strong class="text-gray-800" x-text="fmt(it.outSize)"></strong>
                                <span class="hidden sm:inline text-gray-300">·</span><span class="hidden sm:inline" x-text="it.width + '×' + it.height"></span>
                                <span x-show="it.kept && !it.animated" class="text-[10px] font-bold uppercase text-gray-500 bg-gray-100 rounded px-1.5 py-0.5">already optimal</span>
                                <span x-show="it.animated" class="text-[10px] font-bold uppercase text-amber-700 bg-amber-50 rounded px-1.5 py-0.5" title="Browsers can't re-encode animated GIFs without dropping frames. Choose another format to use the first frame.">animated GIF kept</span>
                            </p>
                        </template>
                        <p x-show="it.status === 'queued' || it.status === 'working'" class="text-xs text-gray-400 mt-0.5">Processing…</p>
                        <p x-show="it.status === 'error'" class="text-xs text-red-600 mt-0.5" x-text="it.error"></p>
                    </div>
                    <span x-show="it.status === 'done'" :class="saved(it) > 0 ? 'bg-accent-100 text-accent-700' : 'bg-gray-100 text-gray-500'" class="text-xs font-extrabold rounded-full px-2.5 py-1 flex-shrink-0"
                          x-text="saved(it) > 0 ? '−' + saved(it) + '%' : (saved(it) < 0 ? '+' + Math.abs(saved(it)) + '%' : '0%')"></span>
                    <div class="flex items-center gap-1 flex-shrink-0">
                        <button type="button" x-show="it.status === 'done'" x-on:click="dl(it)" class="p-2 rounded-lg text-brand-600 hover:bg-brand-50" :aria-label="'Download ' + it.outName" title="Download">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                        </button>
                        <button type="button" x-show="it.status === 'error'" x-on:click="retry(it)" class="p-2 rounded-lg text-amber-600 hover:bg-amber-50" title="Retry" aria-label="Retry">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356M2.985 19.644v-4.992h4.992m10.954-3.432A8.25 8.25 0 005.1 8.4M5.07 14.78A8.25 8.25 0 0018.9 15.6"/></svg>
                        </button>
                        <button type="button" x-on:click="remove(it)" class="p-2 rounded-lg text-gray-400 hover:text-red-500 hover:bg-red-50" :aria-label="'Remove ' + it.name" title="Remove">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </li>
            </template>
        </ul>
    </div>

    {{-- Before / after modal --}}
    <div x-show="compareItem" x-cloak x-transition.opacity class="fixed inset-0 z-[100] bg-gray-950/80 backdrop-blur-sm flex items-center justify-center p-3 sm:p-6"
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
                        <button type="button" x-on:click="closeCompare()" class="p-1.5 rounded-lg hover:bg-gray-100 text-gray-500" aria-label="Close"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
                    </div>
                </div>
                <div class="relative select-none touch-none cp-checker cursor-ew-resize" x-on:pointerdown.prevent="dragSlider($event)">
                    <img :src="compareItem.outUrl" alt="Result" class="block w-full max-h-[70vh] object-contain mx-auto" draggable="false">
                    <img :src="preview.origUrl" alt="Original" draggable="false" class="absolute inset-0 w-full h-full object-contain" :style="`clip-path: inset(0 ${100 - sliderPos}% 0 0)`">
                    <div class="absolute top-0 bottom-0 w-0.5 bg-white shadow-[0_0_0_1px_rgba(0,0,0,.15)]" :style="`left:${sliderPos}%`">
                        <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-9 h-9 rounded-full bg-white shadow-lg flex items-center justify-center text-brand-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3M16 9l4 3-4 3"/></svg></div>
                    </div>
                    <span class="absolute left-3 top-3 text-[11px] font-bold bg-black/60 text-white rounded-full px-2.5 py-1">Original · <span x-text="fmt(compareItem.origSize)"></span></span>
                    <span class="absolute right-3 top-3 text-[11px] font-bold bg-brand-600/90 text-white rounded-full px-2.5 py-1">Result · <span x-text="fmt(compareItem.outSize)"></span></span>
                </div>
            </div>
        </template>
    </div>

    {{-- Page-wide drop hint --}}
    <div x-show="dragging" x-cloak x-transition.opacity class="fixed inset-0 z-[90] bg-brand-600/20 backdrop-blur-[2px] pointer-events-none flex items-center justify-center">
        <div class="bg-white rounded-3xl shadow-2xl px-8 py-6 text-center border-2 border-dashed border-brand-500">
            <p class="text-lg font-extrabold text-brand-700">Drop to add images</p>
            <p class="text-xs text-gray-500">Processed locally — nothing is uploaded</p>
        </div>
    </div>
</div>
