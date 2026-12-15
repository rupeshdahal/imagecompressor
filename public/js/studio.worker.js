/* CompresslyPro Studio — image worker.
 * Decodes, resizes and re-encodes images entirely off the main thread.
 * Nothing here ever touches the network. */
'use strict';

const MAX_PIXELS = 120e6;
const MIME = { jpeg: 'image/jpeg', webp: 'image/webp', png: 'image/png', avif: 'image/avif' };

/* ───────────────────────── helpers ───────────────────────── */

function fitSize(w, h, maxDim) {
    if (!maxDim || Math.max(w, h) <= maxDim) return [w, h];
    const s = maxDim / Math.max(w, h);
    return [Math.max(1, Math.round(w * s)), Math.max(1, Math.round(h * s))];
}

/** High-quality downscale: halve repeatedly (box-ish), then the final step. Avoids aliasing. */
function resample(bitmap, tw, th) {
    let src = bitmap, sw = bitmap.width, sh = bitmap.height;
    while (sw / 2 >= tw && sh / 2 >= th) {
        const nw = Math.max(tw, Math.floor(sw / 2)), nh = Math.max(th, Math.floor(sh / 2));
        const c = new OffscreenCanvas(nw, nh);
        const g = c.getContext('2d');
        g.imageSmoothingQuality = 'high';
        g.drawImage(src, 0, 0, nw, nh);
        if (src !== bitmap) src.width = src.height = 0;
        src = c; sw = nw; sh = nh;
    }
    const out = new OffscreenCanvas(tw, th);
    const g = out.getContext('2d', { willReadFrequently: false });
    g.imageSmoothingQuality = 'high';
    g.drawImage(src, 0, 0, tw, th);
    if (src !== bitmap) src.width = src.height = 0;
    return out;
}

async function decode(file) {
    try {
        return await createImageBitmap(file, { imageOrientation: 'from-image' });
    } catch (e) {
        return await createImageBitmap(file);
    }
}

/* ───────────────────── PNG palette encoder ───────────────────── */

const CRC_TABLE = (() => {
    const t = new Uint32Array(256);
    for (let n = 0; n < 256; n++) {
        let c = n;
        for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1;
        t[n] = c >>> 0;
    }
    return t;
})();

function crc32(buf, crc = 0xFFFFFFFF) {
    for (let i = 0; i < buf.length; i++) crc = CRC_TABLE[(crc ^ buf[i]) & 0xFF] ^ (crc >>> 8);
    return crc;
}

function chunk(type, data) {
    const out = new Uint8Array(12 + data.length);
    const dv = new DataView(out.buffer);
    dv.setUint32(0, data.length);
    for (let i = 0; i < 4; i++) out[4 + i] = type.charCodeAt(i);
    out.set(data, 8);
    dv.setUint32(8 + data.length, (crc32(out.subarray(4, 8 + data.length)) ^ 0xFFFFFFFF) >>> 0);
    return out;
}

async function deflate(bytes) {
    const cs = new CompressionStream('deflate');           // zlib-wrapped, what PNG IDAT needs
    const stream = new Blob([bytes]).stream().pipeThrough(cs);
    return new Uint8Array(await new Response(stream).arrayBuffer());
}

/**
 * Median-cut quantiser over a 5-5-5-3 (RGBA) histogram + Floyd–Steinberg dithering.
 * Returns { palette: Uint8Array(RGBA*n), indices: Uint8Array, count }.
 */
function quantize(img, maxColors, dither) {
    const { data, width: w, height: h } = img;
    const N = w * h;
    const BINS = 1 << 18;                                    // 5+5+5+3 bits
    const cnt = new Uint32Array(BINS);
    const sum = new Float64Array(BINS * 4);
    let hasAlpha = false;

    for (let i = 0, p = 0; i < N; i++, p += 4) {
        const r = data[p], g = data[p + 1], b = data[p + 2], a = data[p + 3];
        if (a < 255) hasAlpha = true;
        const k = ((r >> 3) << 13) | ((g >> 3) << 8) | ((b >> 3) << 3) | (a >> 5);
        cnt[k]++;
        const s = k * 4;
        sum[s] += r; sum[s + 1] += g; sum[s + 2] += b; sum[s + 3] += a;
    }

    // Collect non-empty bins
    const keys = [];
    for (let k = 0; k < BINS; k++) if (cnt[k]) keys.push(k);

    const avg = (k) => {
        const c = cnt[k], s = k * 4;
        return [sum[s] / c, sum[s + 1] / c, sum[s + 2] / c, sum[s + 3] / c];
    };

    // Few colours already? Use them directly.
    let boxes;
    if (keys.length <= maxColors) {
        boxes = keys.map((k) => [k]);
    } else {
        const stats = (list) => {                            // range per channel
            const mn = [255, 255, 255, 255], mx = [0, 0, 0, 0];
            for (const k of list) {
                const v = avg(k);
                for (let c = 0; c < 4; c++) { if (v[c] < mn[c]) mn[c] = v[c]; if (v[c] > mx[c]) mx[c] = v[c]; }
            }
            return [mn, mx];
        };
        const make = (list) => {
            const [mn, mx] = stats(list);
            // weight alpha a little less so opaque art doesn't waste entries
            const rng = [mx[0] - mn[0], mx[1] - mn[1], mx[2] - mn[2], (mx[3] - mn[3]) * 0.8];
            let ch = 0; for (let c = 1; c < 4; c++) if (rng[c] > rng[ch]) ch = c;
            let pop = 0; for (const k of list) pop += cnt[k];
            return { list, ch, range: rng[ch], pop };
        };
        boxes = [make(keys)];
        while (boxes.length < maxColors) {
            // pick the box with the biggest (range * sqrt(pop)) that can still be split
            let bi = -1, bs = 0;
            for (let i = 0; i < boxes.length; i++) {
                const b = boxes[i];
                if (b.list.length < 2) continue;
                const score = b.range * Math.sqrt(b.pop);
                if (score > bs) { bs = score; bi = i; }
            }
            if (bi < 0) break;
            const b = boxes[bi];
            const ch = b.ch;
            b.list.sort((x, y) => avg(x)[ch] - avg(y)[ch]);
            // split at population median
            let acc = 0, half = b.pop / 2, cut = 1;
            for (let i = 0; i < b.list.length; i++) {
                acc += cnt[b.list[i]];
                if (acc >= half) { cut = Math.min(Math.max(i + 1, 1), b.list.length - 1); break; }
            }
            boxes.splice(bi, 1, make(b.list.slice(0, cut)), make(b.list.slice(cut)));
        }
        boxes = boxes.map((b) => b.list);
    }

    // Palette = population-weighted mean of each box
    const n = boxes.length;
    const pal = new Float32Array(n * 4);
    for (let i = 0; i < n; i++) {
        let r = 0, g = 0, b = 0, a = 0, c = 0;
        for (const k of boxes[i]) {
            const s = k * 4;
            r += sum[s]; g += sum[s + 1]; b += sum[s + 2]; a += sum[s + 3]; c += cnt[k];
        }
        pal[i * 4] = r / c; pal[i * 4 + 1] = g / c; pal[i * 4 + 2] = b / c; pal[i * 4 + 3] = a / c;
    }

    // Nearest palette entry, memoised per histogram bin
    const nearest = new Int16Array(BINS).fill(-1);
    const lookup = (r, g, b, a) => {
        const k = ((r >> 3) << 13) | ((g >> 3) << 8) | ((b >> 3) << 3) | (a >> 5);
        let v = nearest[k];
        if (v >= 0) return v;
        let best = 0, bd = Infinity;
        for (let i = 0; i < n; i++) {
            const dr = pal[i * 4] - r, dg = pal[i * 4 + 1] - g, db = pal[i * 4 + 2] - b, da = pal[i * 4 + 3] - a;
            const d = dr * dr * 0.299 + dg * dg * 0.587 + db * db * 0.114 + da * da * 0.9;
            if (d < bd) { bd = d; best = i; }
        }
        nearest[k] = best;
        return best;
    };

    const idx = new Uint8Array(N);
    const clamp = (v) => (v < 0 ? 0 : v > 255 ? 255 : v);

    if (dither) {
        const strength = 0.75;
        let cur = new Float32Array((w + 2) * 3), nxt = new Float32Array((w + 2) * 3);
        for (let y = 0; y < h; y++) {
            nxt.fill(0);
            for (let x = 0; x < w; x++) {
                const p = (y * w + x) * 4, e = (x + 1) * 3;
                const a = data[p + 3];
                const r = clamp(data[p] + cur[e]), g = clamp(data[p + 1] + cur[e + 1]), b = clamp(data[p + 2] + cur[e + 2]);
                const i = lookup(r | 0, g | 0, b | 0, a);
                idx[y * w + x] = i;
                const er = (r - pal[i * 4]) * strength, eg = (g - pal[i * 4 + 1]) * strength, eb = (b - pal[i * 4 + 2]) * strength;
                // distribute: 7/16 right, 3/16 below-left, 5/16 below, 1/16 below-right
                cur[e + 3] += er * 0.4375; cur[e + 4] += eg * 0.4375; cur[e + 5] += eb * 0.4375;
                nxt[e - 3] += er * 0.1875; nxt[e - 2] += eg * 0.1875; nxt[e - 1] += eb * 0.1875;
                nxt[e] += er * 0.3125; nxt[e + 1] += eg * 0.3125; nxt[e + 2] += eb * 0.3125;
                nxt[e + 3] += er * 0.0625; nxt[e + 4] += eg * 0.0625; nxt[e + 5] += eb * 0.0625;
            }
            const t = cur; cur = nxt; nxt = t;
        }
    } else {
        for (let i = 0, p = 0; i < N; i++, p += 4) idx[i] = lookup(data[p], data[p + 1], data[p + 2], data[p + 3]);
    }

    const palette = new Uint8Array(n * 4);
    for (let i = 0; i < n * 4; i++) palette[i] = Math.round(pal[i]);
    return { palette, indices: idx, count: n, hasAlpha };
}

async function encodePalettePng(imageData, colors, dither) {
    const { width: w, height: h } = imageData;
    const q = quantize(imageData, colors, dither);
    const n = q.count;
    const depth = n <= 2 ? 1 : n <= 4 ? 2 : n <= 16 ? 4 : 8;
    const rowBytes = Math.ceil((w * depth) / 8);
    const raw = new Uint8Array((rowBytes + 1) * h);
    const perByte = 8 / depth;
    for (let y = 0; y < h; y++) {
        const o = y * (rowBytes + 1);
        raw[o] = 0;
        if (depth === 8) {
            raw.set(q.indices.subarray(y * w, y * w + w), o + 1);
        } else {
            for (let x = 0; x < w; x++) {
                const v = q.indices[y * w + x];
                const shift = 8 - depth - (x % perByte) * depth;
                raw[o + 1 + ((x / perByte) | 0)] |= v << shift;
            }
        }
    }

    const ihdr = new Uint8Array(13);
    const dv = new DataView(ihdr.buffer);
    dv.setUint32(0, w); dv.setUint32(4, h);
    ihdr[8] = depth; ihdr[9] = 3;                            // colour type 3 = indexed

    const plte = new Uint8Array(n * 3);
    const trns = new Uint8Array(n);
    let lastNonOpaque = -1;
    for (let i = 0; i < n; i++) {
        plte[i * 3] = q.palette[i * 4]; plte[i * 3 + 1] = q.palette[i * 4 + 1]; plte[i * 3 + 2] = q.palette[i * 4 + 2];
        trns[i] = q.palette[i * 4 + 3];
        if (trns[i] < 255) lastNonOpaque = i;
    }

    const parts = [
        new Uint8Array([137, 80, 78, 71, 13, 10, 26, 10]),
        chunk('IHDR', ihdr),
        chunk('PLTE', plte),
    ];
    if (lastNonOpaque >= 0) parts.push(chunk('tRNS', trns.subarray(0, lastNonOpaque + 1)));
    parts.push(chunk('IDAT', await deflate(raw)), chunk('IEND', new Uint8Array(0)));
    return new Blob(parts, { type: 'image/png' });
}

/* ───────────────────────── main job ───────────────────────── */

async function encodeLossy(canvas, type, quality) {
    const blob = await canvas.convertToBlob({ type, quality });
    if (blob.type !== type) throw new Error('unsupported:' + type);
    return blob;
}

/** Binary-search quality so the result lands just under targetBytes. */
async function encodeToTarget(canvas, type, targetBytes) {
    let lo = 0.05, hi = 0.95, best = null;
    for (let i = 0; i < 7; i++) {
        const q = (lo + hi) / 2;
        const b = await encodeLossy(canvas, type, q);
        if (b.size <= targetBytes) { best = b; lo = q; } else { hi = q; }
    }
    return best || (await encodeLossy(canvas, type, 0.05));
}

async function process(job) {
    const { file, opts } = job;
    const t0 = performance.now();
    const bmp = await decode(file);
    const ow = bmp.width, oh = bmp.height;
    if (ow * oh > MAX_PIXELS) { bmp.close(); throw new Error('Image is too large (over 120 megapixels).'); }

    const [tw, th] = fitSize(ow, oh, opts.maxDim);
    const resized = tw !== ow || th !== oh;
    let src = bmp;
    if (resized) src = resample(bmp, tw, th);

    let fmt = opts.format;
    if (fmt === 'auto') {
        fmt = { 'image/jpeg': 'jpeg', 'image/png': 'png', 'image/webp': 'webp', 'image/avif': 'avif' }[file.type] || 'webp';
    }
    const type = MIME[fmt];

    const canvas = new OffscreenCanvas(tw, th);
    const ctx = canvas.getContext('2d');
    if (fmt === 'jpeg') { ctx.fillStyle = opts.bg || '#ffffff'; ctx.fillRect(0, 0, tw, th); }
    ctx.drawImage(src, 0, 0, tw, th);

    let thumb = null;
    if (job.thumb) {
        const s = 144 / Math.max(tw, th), sw = Math.max(1, Math.round(tw * Math.min(1, s))), sh = Math.max(1, Math.round(th * Math.min(1, s)));
        const tc = new OffscreenCanvas(sw, sh);
        const tg = tc.getContext('2d'); tg.imageSmoothingQuality = 'high';
        tg.drawImage(canvas, 0, 0, sw, sh);
        thumb = await tc.convertToBlob({ type: 'image/jpeg', quality: 0.7 });
    }

    let blob;
    const q = Math.min(100, Math.max(1, opts.quality)) / 100;
    if (fmt === 'png') {
        const lossless = await encodeLossy(canvas, 'image/png');
        if (q >= 0.995 || typeof CompressionStream === 'undefined') {
            blob = lossless;
        } else {
            const colors = Math.round(Math.min(256, Math.max(8, 8 + Math.pow(q, 1.4) * 248)));
            const imgData = ctx.getImageData(0, 0, tw, th);
            const pal = await encodePalettePng(imgData, colors, true);
            blob = pal.size < lossless.size ? pal : lossless;
        }
    } else if (opts.targetKB > 0) {
        blob = await encodeToTarget(canvas, type, opts.targetKB * 1024);
    } else {
        blob = await encodeLossy(canvas, type, q);
    }

    if (src !== bmp) src.width = src.height = 0;
    bmp.close();
    canvas.width = canvas.height = 0;

    return { blob, thumb, width: tw, height: th, origWidth: ow, origHeight: oh, resized, format: fmt, ms: Math.round(performance.now() - t0) };
}

/** Feature probe: which output types can this browser actually encode? */
async function probe() {
    const out = { jpeg: true, png: true, webp: false, avif: false };
    try {
        const c = new OffscreenCanvas(2, 2); c.getContext('2d').fillRect(0, 0, 2, 2);
        for (const f of ['webp', 'avif']) {
            try { out[f] = (await c.convertToBlob({ type: MIME[f], quality: 0.5 })).type === MIME[f]; } catch (_) { /* unsupported */ }
        }
    } catch (_) { /* no OffscreenCanvas */ out.jpeg = out.png = false; }
    return out;
}

self.onmessage = async (e) => {
    const m = e.data;
    if (m.cmd === 'probe') { self.postMessage({ cmd: 'probe', support: await probe() }); return; }
    try {
        const r = await process(m);
        self.postMessage({ id: m.id, token: m.token, ok: true, ...r });
    } catch (err) {
        self.postMessage({ id: m.id, token: m.token, ok: false, error: String((err && err.message) || err) });
    }
};
