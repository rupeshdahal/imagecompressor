{{-- PDF → Image, rendered entirely in the browser with a self-hosted copy of pdf.js. --}}
<style>
    .cp-range { -webkit-appearance: none; appearance: none; width: 100%; height: 8px; border-radius: 9999px; outline: none; cursor: pointer; }
    .cp-range::-webkit-slider-thumb { -webkit-appearance: none; width: 22px; height: 22px; border-radius: 50%; background: #fff; border: 3px solid #ef4444; box-shadow: 0 2px 8px rgba(239,68,68,.4); }
    .cp-range::-moz-range-thumb { width: 18px; height: 18px; border-radius: 50%; background: #fff; border: 3px solid #ef4444; }
    .cp-checker { background-color: #f3f4f6; background-image: conic-gradient(#e5e7eb 25%, transparent 0 50%, #e5e7eb 0 75%, transparent 0); background-size: 18px 18px; }
</style>
@include('partials.tool-touch')
<div class="cp-tool" x-data="pdfToImg()" x-on:dragover.prevent="dragging = true" x-on:dragleave.prevent="dragging = false" x-on:drop.prevent="onDrop($event)">

    <div class="flex items-center justify-center gap-2 text-xs text-gray-500 mb-3">
        <svg class="w-4 h-4 text-accent-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
        <span><strong class="text-gray-700">100% private.</strong> Your PDF is rendered in your browser — nothing is uploaded.</span>
    </div>

    <label x-show="!file" class="block cursor-pointer rounded-3xl border-2 border-dashed text-center py-12 transition-all" :class="dragging ? 'border-red-500 bg-red-50' : 'border-gray-300 hover:border-red-400 bg-white'">
        <input type="file" class="sr-only" accept="application/pdf,.pdf" x-on:change="onPick($event)" aria-label="Choose a PDF">
        <div class="flex flex-col items-center gap-2 px-4">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-red-500 to-rose-600 text-white flex items-center justify-center shadow-lg shadow-red-500/30">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
            </div>
            <p class="text-lg font-bold text-gray-800">Drop a PDF here, or <span class="text-red-600 underline decoration-2 underline-offset-2">browse</span></p>
            <p class="text-xs text-gray-400" x-text="loading ? 'Opening PDF…' : 'Up to 200 MB · every page can be exported'"></p>
        </div>
    </label>
    <p x-show="notice" x-text="notice" class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-3 py-2" role="status"></p>

    <div x-show="file" x-cloak class="mt-4 space-y-4">
        {{-- Live preview --}}
        <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm overflow-hidden">
            <div class="relative cp-checker flex items-center justify-center min-h-[240px] max-h-[460px] overflow-hidden">
                <img x-show="previewUrl" :src="previewUrl" alt="Page preview" class="max-w-full max-h-[460px] object-contain transition-opacity" :class="previewBusy && 'opacity-60'">
                <div x-show="previewBusy" class="absolute top-3 right-3 bg-white/90 rounded-full px-2.5 py-1 text-[11px] font-semibold text-red-700 shadow">Rendering…</div>
                <span class="absolute left-3 top-3 text-[11px] font-bold rounded-full px-2.5 py-1 text-white bg-red-600/90" x-text="'Page ' + previewN + ' of ' + pages.length"></span>
            </div>
            <div class="flex items-center justify-between px-3 py-2.5 border-t border-gray-100 text-xs text-gray-500 gap-2">
                <span class="truncate"><span class="font-semibold text-gray-700" x-text="name"></span> · <span x-text="previewDims"></span> · ≈ <strong class="text-gray-800" x-text="fmt(previewSize)"></strong> per page</span>
                <button type="button" x-on:click="reset()" class="px-2 font-semibold text-gray-500 hover:text-red-500 flex-shrink-0">Change PDF</button>
            </div>
        </div>

        {{-- Options --}}
        <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="grid grid-cols-3 gap-1.5" role="radiogroup" aria-label="Output format">
                <template x-for="f in [['jpg','JPG'],['png','PNG'],['webp','WebP']]" :key="f[0]">
                    <button type="button" x-on:click="opts.format = f[0]; onOpts()" :class="opts.format === f[0] ? 'bg-red-600 text-white shadow-md shadow-red-500/30' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'" class="py-2 rounded-xl text-sm font-bold transition-all" x-text="f[1]"></button>
                </template>
            </div>
            <div class="grid sm:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Resolution</span><span class="text-xs font-semibold text-red-700" x-text="opts.dpi + ' DPI'"></span></div>
                    <input type="range" class="cp-range" min="50" max="400" step="10" x-model.number="opts.dpi" x-on:input="onOpts()" :style="track(opts.dpi, 50, 400)" aria-label="Resolution in DPI">
                    <div class="flex gap-1.5 mt-2"><template x-for="d in [72,150,200,300]" :key="d"><button type="button" x-on:click="opts.dpi = d; onOpts()" class="px-2.5 py-1 rounded-lg border border-gray-200 text-xs font-semibold text-gray-600 hover:border-red-400" x-text="d"></button></template></div>
                </div>
                <div x-show="opts.format !== 'png'">
                    <div class="flex justify-between mb-1.5"><span class="text-xs font-bold uppercase tracking-wide text-gray-500">Quality</span><span class="text-xs font-semibold text-red-700" x-text="opts.quality + '%'"></span></div>
                    <input type="range" class="cp-range" min="30" max="100" x-model.number="opts.quality" x-on:input="onOpts()" :style="track(opts.quality, 30, 100)" aria-label="Quality">
                </div>
            </div>
        </div>

        {{-- Pages --}}
        <div class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-4">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wide text-gray-500">Pages <span class="text-gray-400 normal-case font-semibold" x-text="'(' + selectedCount + ' selected)'"></span></span>
                <span class="text-xs font-semibold"><button type="button" x-on:click="selectAll(true)" class="px-3 text-red-600 hover:underline">All</button> · <button type="button" x-on:click="selectAll(false)" class="px-3 text-gray-500 hover:underline">None</button></span>
            </div>
            <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5 max-h-72 overflow-y-auto pr-1">
                <template x-for="p in pages" :key="p.n">
                    <div class="relative rounded-lg overflow-hidden ring-1 cursor-pointer" :class="previewN === p.n ? 'ring-2 ring-red-500' : 'ring-gray-200'" x-on:click="pick(p.n)">
                        <div class="aspect-[3/4] bg-gray-100 flex items-center justify-center"><img x-show="p.thumb" :src="p.thumb" alt="" class="w-full h-full object-contain"><span x-show="!p.thumb" class="text-xs text-gray-300">…</span></div>
                        <label class="absolute top-1 left-1 bg-white/90 rounded px-1 py-0.5 flex items-center gap-1 text-[10px] font-bold text-gray-700" x-on:click.stop>
                            <input type="checkbox" x-model="p.on" class="rounded text-red-600 w-3 h-3"><span x-text="p.n"></span>
                        </label>
                    </div>
                </template>
            </div>
        </div>

        {{-- Action + results --}}
        <div class="rounded-2xl bg-gradient-to-r from-red-500 to-rose-600 text-white p-4 sm:p-5 shadow-lg shadow-red-500/20">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <p class="text-xl font-extrabold" x-text="results.length ? results.length + ' image' + (results.length > 1 ? 's' : '') + ' ready' : selectedCount + ' page' + (selectedCount === 1 ? '' : 's') + ' selected'"></p>
                <div class="flex gap-2">
                    <button type="button" x-on:click="convert()" :disabled="busy || !selectedCount" class="px-4 py-2 rounded-xl bg-white text-red-700 text-sm font-bold hover:bg-red-50 disabled:opacity-60" x-text="busy ? 'Converting ' + progress + '%' : (results.length ? 'Convert again' : 'Convert pages')"></button>
                    <button type="button" x-show="results.length > 1" x-on:click="zip()" :disabled="zipping" class="px-4 py-2 rounded-xl bg-white/20 hover:bg-white/30 text-sm font-bold" x-text="zipping ? 'Zipping…' : 'Download ZIP'"></button>
                </div>
            </div>
            <div class="mt-3 h-1.5 rounded-full bg-white/25 overflow-hidden" x-show="busy"><div class="h-full bg-white rounded-full transition-all" :style="`width:${progress}%`"></div></div>
        </div>
        <ul x-show="results.length" class="space-y-2">
            <template x-for="r in results" :key="r.n">
                <li class="bg-white rounded-2xl border border-gray-200/70 shadow-sm p-3 flex items-center gap-3">
                    <img :src="r.url" alt="" class="w-14 h-14 rounded-xl object-cover bg-gray-100 ring-1 ring-gray-200">
                    <div class="min-w-0 flex-1"><p class="text-sm font-semibold text-gray-800 truncate" x-text="r.name"></p><p class="text-xs text-gray-500"><span x-text="r.dims"></span> · <strong class="text-gray-800" x-text="fmt(r.size)"></strong></p></div>
                    <button type="button" x-on:click="dl(r)" class="px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold">Download</button>
                </li>
            </template>
        </ul>
    </div>
</div>
