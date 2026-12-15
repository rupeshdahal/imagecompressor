{{-- Image → PDF, built entirely in the browser. --}}
<style>
    .cp-range { -webkit-appearance: none; appearance: none; width: 100%; height: 8px; border-radius: 9999px; outline: none; cursor: pointer; }
    .cp-range::-webkit-slider-thumb { -webkit-appearance: none; width: 22px; height: 22px; border-radius: 50%; background: #fff; border: 3px solid #f59e0b; box-shadow: 0 2px 8px rgba(245,158,11,.4); }
    .cp-range::-moz-range-thumb { width: 18px; height: 18px; border-radius: 50%; background: #fff; border: 3px solid #f59e0b; }
</style>
@include('partials.tool-touch')
<div class="cp-tool" x-data="imgToPdf()"
     x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false" x-on:drop.prevent="onDrop($event)">

    <div class="flex items-center justify-center gap-2 text-xs text-gray-500 mb-3">
        <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        <span><strong class="text-gray-700">100% private.</strong> The PDF is built in your browser — nothing is uploaded.</span>
    </div>

    <label class="block cursor-pointer rounded-3xl border-2 border-dashed text-center transition-all" :class="[dragging ? 'border-amber-500 bg-amber-50' : 'border-gray-300 hover:border-amber-400 bg-white', hasItems ? 'py-4' : 'py-12']">
        <input type="file" class="sr-only" multiple accept="image/*" x-on:change="onPick($event)" aria-label="Choose images">
        <div class="flex flex-col items-center gap-2 px-4">
            <div x-show="!hasItems" class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-lg shadow-amber-500/30">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
            </div>
            <p class="font-bold text-gray-800" :class="hasItems ? 'text-sm' : 'text-lg'"><span x-show="!hasItems">Drop images here, or <span class="text-amber-600 underline decoration-2 underline-offset-2">browse</span></span><span x-show="hasItems" class="text-amber-600">+ Add more images</span></p>
            <p x-show="!hasItems" class="text-xs text-gray-400">Each image becomes one PDF page · reorder and rotate below</p>
        </div>
    </label>
    <p x-show="notice" x-text="notice" class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2" role="status"></p>

    <div x-show="hasItems" x-cloak class="mt-4 space-y-4">
        {{-- Options --}}
        <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="grid sm:grid-cols-3 gap-3">
                <label class="text-xs font-bold uppercase tracking-wide text-gray-500">Page size
                    <select x-model="opts.page" x-on:change="invalidate()" class="mt-1.5 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm font-medium normal-case py-2 px-2">
                        <option value="a4">A4</option><option value="letter">US Letter</option><option value="a3">A3</option><option value="a5">A5</option><option value="legal">US Legal</option><option value="fit">Fit to image</option>
                    </select></label>
                <label class="text-xs font-bold uppercase tracking-wide text-gray-500">Orientation
                    <select x-model="opts.orient" x-on:change="invalidate()" :disabled="opts.page === 'fit'" class="mt-1.5 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm font-medium normal-case py-2 px-2 disabled:opacity-50">
                        <option value="auto">Auto (match each image)</option><option value="portrait">Portrait</option><option value="landscape">Landscape</option>
                    </select></label>
                <label class="text-xs font-bold uppercase tracking-wide text-gray-500">Image fit
                    <select x-model="opts.fit" x-on:change="invalidate()" class="mt-1.5 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm font-medium normal-case py-2 px-2">
                        <option value="contain">Fit inside (no crop)</option><option value="cover">Fill page (crop)</option><option value="stretch">Stretch</option>
                    </select></label>
            </div>
            <div class="grid sm:grid-cols-3 gap-x-5 gap-y-4">
                <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Margin</span><span class="text-xs font-semibold text-amber-700" x-text="opts.margin + ' mm'"></span></div>
                    <input type="range" class="cp-range" min="0" max="40" x-model.number="opts.margin" x-on:input="invalidate()" :style="track(opts.margin, 0, 40)" aria-label="Margin"></div>
                <div><div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Image quality</span><span class="text-xs font-semibold text-amber-700" x-text="opts.quality + '%'"></span></div>
                    <input type="range" class="cp-range" min="30" max="100" x-model.number="opts.quality" x-on:input="invalidate()" :style="track(opts.quality, 30, 100)" aria-label="Image quality"></div>
                <label class="text-xs font-bold uppercase tracking-wide text-gray-500">Max image side
                    <select x-model.number="opts.maxDim" x-on:change="invalidate()" class="mt-1.5 w-full rounded-lg border border-gray-200 bg-gray-50 text-sm font-medium normal-case py-2 px-2">
                        <option value="1600">1600 px (small file)</option><option value="2400">2400 px (balanced)</option><option value="3600">3600 px (print)</option><option value="0">Original</option>
                    </select></label>
            </div>
            <label class="flex items-center gap-3 text-sm font-semibold text-gray-700">Page colour <input type="color" x-model="opts.bg" x-on:input="invalidate()" class="h-8 w-14 rounded-md border border-gray-200 p-0.5 bg-white cursor-pointer"></label>
        </div>

        {{-- Live page preview + ordering --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            <template x-for="(it, i) in items" :key="it.id">
                <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-2.5">
                    <div class="relative w-full shadow-md ring-1 ring-gray-200 overflow-hidden" :style="pageStyle(it)">
                        <div :style="areaStyle(it)"><img :src="it.thumb" alt="" :style="imgStyle(it)" draggable="false"></div>
                        <span class="absolute left-1.5 top-1.5 text-[10px] font-bold bg-black/60 text-white rounded-full px-1.5 py-0.5" x-text="i + 1"></span>
                    </div>
                    <p class="mt-2 text-[11px] text-gray-500 truncate" x-text="it.name" :title="it.name"></p>
                    <div class="grid grid-cols-4 mt-1 place-items-center">
                        <div class="contents">
                            <button type="button" x-on:click="move(i, -1)" :disabled="i === 0" class="cp-icon-btn p-1.5 rounded-md hover:bg-gray-100 disabled:opacity-30" aria-label="Move earlier">◀</button>
                            <button type="button" x-on:click="move(i, 1)" :disabled="i === items.length - 1" class="cp-icon-btn p-1.5 rounded-md hover:bg-gray-100 disabled:opacity-30" aria-label="Move later">▶</button>
                            <button type="button" x-on:click="rotate(it)" class="cp-icon-btn p-1.5 rounded-md hover:bg-gray-100" aria-label="Rotate 90°" title="Rotate 90°">⟳</button>
                        </div>
                        <button type="button" x-on:click="remove(i)" class="cp-icon-btn p-1.5 rounded-md text-gray-400 hover:text-red-500 hover:bg-red-50" aria-label="Remove">✕</button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Action --}}
        <div class="rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 text-white p-4 sm:p-5 shadow-lg shadow-amber-500/20">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-white/80 font-bold" x-text="result ? 'PDF ready' : 'Ready to build'"></p>
                    <p class="text-xl font-extrabold" x-text="result ? (items.length + (items.length > 1 ? ' pages · ' : ' page · ') + fmt(resultSize)) : (items.length + (items.length > 1 ? ' images' : ' image'))"></p>
                </div>
                <div class="flex gap-2">
                    <button type="button" x-on:click="clear()" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-sm font-semibold">Clear</button>
                    <button type="button" x-show="!result" x-on:click="build()" :disabled="busy" class="px-4 py-2 rounded-xl bg-white text-amber-700 text-sm font-bold hover:bg-amber-50 disabled:opacity-60" x-text="busy ? 'Building ' + progress + '%' : 'Create PDF'"></button>
                    <button type="button" x-show="result" x-on:click="download()" class="px-4 py-2 rounded-xl bg-white text-amber-700 text-sm font-bold hover:bg-amber-50">Download PDF</button>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full bg-white/25 overflow-hidden" x-show="busy"><div class="h-full bg-white rounded-full transition-all" :style="`width:${progress}%`"></div></div>
        </div>
    </div>
</div>
