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

/* ───────────────────────── geometry ───────────────────────── */

const RATIOS = { '1:1': 1, '4:3': 4 / 3, '3:2': 3 / 2, '16:9': 16 / 9, '9:16': 9 / 16, '4:5': 4 / 5, '3:4': 3 / 4, '2:3': 2 / 3 };

function mul(A, B) {   // apply B first, then A  (affine [a b c d e f])
    return [
        A[0] * B[0] + A[2] * B[1], A[1] * B[0] + A[3] * B[1],
        A[0] * B[2] + A[2] * B[3], A[1] * B[2] + A[3] * B[3],
        A[0] * B[4] + A[2] * B[5] + A[4], A[1] * B[4] + A[3] * B[5] + A[5],
    ];
}

/** Works out the crop rectangle (as fractions of the rotated image) and the final size. */
function plan(w, h, o) {
    const rot = (((o.rotate || 0) % 360) + 360) % 360;
    const swap = rot === 90 || rot === 270;
    const rw = swap ? h : w, rh = swap ? w : h;
    const c = o.crop || {};
    const rs = o.resize || { mode: 'none' };

    // aspect ratio of the crop window
    let ratio = rw / rh;
    if (rs.mode === 'exact' && rs.fit === 'cover' && rs.w > 0 && rs.h > 0) ratio = rs.w / rs.h;
    else if (c.aspect === 'custom' && c.rw > 0 && c.rh > 0) ratio = c.rw / c.rh;
    else if (RATIOS[c.aspect]) ratio = RATIOS[c.aspect];
    if (c.swapAspect && ratio !== rw / rh) ratio = 1 / ratio;

    let cw, ch;
    if (rw / rh > ratio) { ch = rh; cw = rh * ratio; } else { cw = rw; ch = rw / ratio; }
    const z = Math.min(8, Math.max(1, c.zoom || 1));
    cw /= z; ch /= z;
    cw = Math.max(1, Math.min(rw, cw)); ch = Math.max(1, Math.min(rh, ch));
    const px = c.x == null ? 0.5 : c.x, py = c.y == null ? 0.5 : c.y;
    const cx = (rw - cw) * Math.min(1, Math.max(0, px));
    const cy = (rh - ch) * Math.min(1, Math.max(0, py));

    // output size
    let tw = cw, th = ch, ix = 0, iy = 0, iw, ih;
    if (rs.mode === 'percent') {
        const p = Math.max(1, rs.percent || 100) / 100;
        tw = cw * p; th = ch * p;
    } else if (rs.mode === 'box') {
        let s = Infinity;
        if (rs.w > 0) s = Math.min(s, rs.w / cw);
        if (rs.h > 0) s = Math.min(s, rs.h / ch);
        if (!isFinite(s)) s = 1;
        if (rs.noUpscale !== false) s = Math.min(s, 1);
        tw = cw * s; th = ch * s;
    } else if (rs.mode === 'exact') {
        const W = rs.w > 0 ? rs.w : (rs.h > 0 ? cw * (rs.h / ch) : cw);
        const H = rs.h > 0 ? rs.h : (rs.w > 0 ? ch * (rs.w / cw) : ch);
        tw = W; th = H;
    }
    tw = Math.max(1, Math.round(tw)); th = Math.max(1, Math.round(th));
    const area = tw * th;
    if (area > MAX_PIXELS) { const f = Math.sqrt(MAX_PIXELS / area); tw = Math.max(1, Math.floor(tw * f)); th = Math.max(1, Math.floor(th * f)); }

    iw = tw; ih = th;
    if (rs.mode === 'exact' && rs.fit === 'contain') {
        const s = Math.min(tw / cw, th / ch);
        iw = Math.max(1, Math.round(cw * s)); ih = Math.max(1, Math.round(ch * s));
        ix = Math.round((tw - iw) / 2); iy = Math.round((th - ih) / 2);
    }
    return { rot, swap, rw, rh, fx: cx / rw, fy: cy / rh, fw: cw / rw, fh: ch / rh, tw, th, ix, iy, iw, ih };
}

function halve(src) {
    const nw = Math.max(1, Math.floor(src.width / 2)), nh = Math.max(1, Math.floor(src.height / 2));
    const c = new OffscreenCanvas(nw, nh), g = c.getContext('2d');
    g.imageSmoothingQuality = 'high';
    g.drawImage(src, 0, 0, nw, nh);
    return c;
}

/** Draw crop + rotate + flip + resize into a fresh canvas at scale `s` (s<1 for previews). */
function render(bmp, P, o, s, fillBg) {
    const Tw = Math.max(1, Math.round(P.tw * s)), Th = Math.max(1, Math.round(P.th * s));
    const iw = P.iw * s, ih = P.ih * s;
    let src = bmp, shrunk = false;
    const kmin = Math.min(iw / (P.fw * P.rw), ih / (P.fh * P.rh));
    if (kmin < 0.5) {
        const n = Math.min(6, Math.floor(Math.log2(1 / kmin)));
        for (let i = 0; i < n; i++) { const nx = halve(src); if (shrunk) src.width = src.height = 0; src = nx; shrunk = true; }
    }
    const sw = src.width, sh = src.height;
    const rw = P.swap ? sh : sw, rh = P.swap ? sw : sh;
    const cx = P.fx * rw, cy = P.fy * rh, cw = P.fw * rw, ch = P.fh * rh;

    let R;
    switch (P.rot) {
        case 90:  R = [0, 1, -1, 0, sh, 0]; break;
        case 180: R = [-1, 0, 0, -1, sw, sh]; break;
        case 270: R = [0, -1, 1, 0, 0, sw]; break;
        default:  R = [1, 0, 0, 1, 0, 0];
    }
    let M = R;
    if (o.flipH) M = mul([-1, 0, 0, 1, rw, 0], M);
    if (o.flipV) M = mul([1, 0, 0, -1, 0, rh], M);
    const kx = iw / cw, ky = ih / ch;
    M = mul([kx, 0, 0, ky, -cx * kx + P.ix * s, -cy * ky + P.iy * s], M);

    const canvas = new OffscreenCanvas(Tw, Th);
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    if (fillBg) { ctx.fillStyle = fillBg; ctx.fillRect(0, 0, Tw, Th); }
    ctx.imageSmoothingQuality = 'high';
    ctx.setTransform(M[0], M[1], M[2], M[3], M[4], M[5]);
    ctx.drawImage(src, 0, 0);
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    if (shrunk) src.width = src.height = 0;
    return { canvas, ctx, Tw, Th };
}

/* ───────────────────────── adjustments ───────────────────────── */

function hasAdjust(a) {
    return a && (a.brightness !== 100 || a.contrast !== 100 || a.saturation !== 100 || a.grayscale > 0 || a.sepia > 0 || a.blur > 0 || a.sharpen > 0);
}

function adjust(R, a, s) {
    const { canvas, ctx, Tw, Th } = R;
    if (a.blur > 0 && typeof ctx.filter === 'string') {
        const tmp = new OffscreenCanvas(Tw, Th), tg = tmp.getContext('2d');
        tg.filter = `blur(${(a.blur * s).toFixed(2)}px)`;
        tg.drawImage(canvas, 0, 0);
        ctx.clearRect(0, 0, Tw, Th); ctx.drawImage(tmp, 0, 0);
        tmp.width = tmp.height = 0;
    }
    const needPix = a.brightness !== 100 || a.contrast !== 100 || a.saturation !== 100 || a.grayscale > 0 || a.sepia > 0 || a.sharpen > 0;
    if (!needPix) return;
    const img = ctx.getImageData(0, 0, Tw, Th), d = img.data, n = d.length;
    const br = a.brightness / 100, ct = a.contrast / 100, sat = a.saturation / 100, gr = a.grayscale / 100, sp = a.sepia / 100;
    if (br !== 1 || ct !== 1 || sat !== 1 || gr > 0 || sp > 0) {
        for (let i = 0; i < n; i += 4) {
            let r = d[i] * br, g = d[i + 1] * br, b = d[i + 2] * br;
            if (ct !== 1) { r = (r - 128) * ct + 128; g = (g - 128) * ct + 128; b = (b - 128) * ct + 128; }
            if (sat !== 1 || gr > 0) {
                const l = 0.299 * r + 0.587 * g + 0.114 * b;
                const k = sat * (1 - gr);
                r = l + (r - l) * k; g = l + (g - l) * k; b = l + (b - l) * k;
            }
            if (sp > 0) {
                const tr = 0.393 * r + 0.769 * g + 0.189 * b, tg = 0.349 * r + 0.686 * g + 0.168 * b, tb = 0.272 * r + 0.534 * g + 0.131 * b;
                r += (tr - r) * sp; g += (tg - g) * sp; b += (tb - b) * sp;
            }
            d[i] = r < 0 ? 0 : r > 255 ? 255 : r; d[i + 1] = g < 0 ? 0 : g > 255 ? 255 : g; d[i + 2] = b < 0 ? 0 : b > 255 ? 255 : b;
        }
    }
    if (a.sharpen > 0) {
        const k = a.sharpen / 100 * 1.2, src = new Uint8ClampedArray(d), W = Tw * 4;
        for (let y = 1; y < Th - 1; y++) {
            for (let x = 1; x < Tw - 1; x++) {
                const p = y * W + x * 4;
                for (let c = 0; c < 3; c++) {
                    const v = src[p + c] * (1 + 4 * k) - k * (src[p + c - 4] + src[p + c + 4] + src[p + c - W] + src[p + c + W]);
                    d[p + c] = v < 0 ? 0 : v > 255 ? 255 : v;
                }
            }
        }
    }
    ctx.putImageData(img, 0, 0);
}

/* ───────────────────────── watermark ───────────────────────── */

function anchor(pos, Tw, Th, w, h, m) {
    const col = pos[1] || 'c', row = pos[0] || 'm';        // e.g. 'tl','mc','br'
    const x = col === 'l' ? m : col === 'r' ? Tw - w - m : (Tw - w) / 2;
    const y = row === 't' ? m : row === 'b' ? Th - h - m : (Th - h) / 2;
    return [x, y];
}

function watermark(R, wm) {
    if (!wm || wm.type === 'none') return;
    const { ctx, Tw, Th } = R;
    const op = Math.min(1, Math.max(0, (wm.opacity == null ? 60 : wm.opacity) / 100));
    const margin = Math.round(Tw * (wm.margin == null ? 3 : wm.margin) / 100);
    const rad = ((wm.rotate || 0) * Math.PI) / 180;
    let w, h, draw;

    if (wm.type === 'text' && wm.text) {
        const px = Math.max(6, Math.round(Tw * (wm.size || 6) / 100));
        const font = `${wm.bold ? '700' : '400'} ${wm.italic ? 'italic ' : ''}${px}px ${wm.font || 'Arial'}, sans-serif`;
        ctx.font = font;
        w = Math.ceil(ctx.measureText(wm.text).width); h = Math.ceil(px * 1.2);
        draw = (x, y) => {
            ctx.font = font; ctx.textBaseline = 'top'; ctx.fillStyle = wm.color || '#ffffff';
            if (wm.shadow) { ctx.shadowColor = 'rgba(0,0,0,.55)'; ctx.shadowBlur = px * 0.15; ctx.shadowOffsetY = px * 0.05; }
            ctx.fillText(wm.text, x, y + px * 0.1);
            ctx.shadowColor = 'transparent'; ctx.shadowBlur = 0; ctx.shadowOffsetY = 0;
        };
    } else if (wm.type === 'image' && wm.logo) {
        w = Math.max(4, Math.round(Tw * (wm.size || 20) / 100)); h = Math.max(4, Math.round(w * wm.logo.height / wm.logo.width));
        draw = (x, y) => ctx.drawImage(wm.logo, x, y, w, h);
    } else return;

    ctx.save();
    ctx.globalAlpha = op;
    const place = (x, y) => {
        ctx.save();
        ctx.translate(x + w / 2, y + h / 2); ctx.rotate(rad); ctx.translate(-w / 2, -h / 2);
        draw(0, 0);
        ctx.restore();
    };
    if (wm.tile) {
        const gap = Math.max(w, h) * 0.6;
        const stepX = w + gap, stepY = h + gap;
        let row = 0;
        for (let y = -h; y < Th + h; y += stepY, row++) {
            for (let x = -w + (row % 2 ? stepX / 2 : 0); x < Tw + w; x += stepX) place(x, y);
        }
    } else {
        const [x, y] = anchor(wm.pos || 'br', Tw, Th, w, h, margin);
        place(x, y);
    }
    ctx.restore();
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

const cache = { key: '', bmp: null };

async function getBitmap(job) {
    const key = job.id + ':' + job.file.size + ':' + job.file.lastModified;
    if (job.cache && cache.key === key && cache.bmp) return { bmp: cache.bmp, owned: false };
    const bmp = await decode(job.file);
    if (job.cache) {
        if (cache.bmp) cache.bmp.close();
        cache.key = key; cache.bmp = bmp;
        return { bmp, owned: false };
    }
    return { bmp, owned: true };
}

function resolveFormat(file, fmt) {
    if (fmt === 'auto') return { 'image/jpeg': 'jpeg', 'image/png': 'png', 'image/webp': 'webp', 'image/avif': 'avif' }[file.type] || 'webp';
    return fmt;
}

async function process(job) {
    const { file, opts } = job;
    const t0 = performance.now();
    const { bmp, owned } = await getBitmap(job);
    try {
        const ow = bmp.width, oh = bmp.height;
        if (ow * oh > MAX_PIXELS) throw new Error('Image is too large (over 120 megapixels).');

        const P = plan(ow, oh, opts);
        const fmt = resolveFormat(file, opts.format);
        const type = MIME[fmt];
        const fillBg = fmt === 'jpeg' || (opts.resize && opts.resize.fit === 'contain' && opts.resize.fillBg) ? (opts.bg || '#ffffff') : null;

        // preview renders at reduced scale so dragging stays instant
        let s = 1;
        if (job.preview) s = Math.min(1, (job.previewMax || 1100) / Math.max(P.tw, P.th));

        const R = render(bmp, P, opts, s, fillBg);
        if (hasAdjust(opts.adjust)) adjust(R, opts.adjust, s);
        watermark(R, opts.watermark);

        let thumb = null;
        if (job.thumb) {
            const k = Math.min(1, 144 / Math.max(R.Tw, R.Th)), sw = Math.max(1, Math.round(R.Tw * k)), sh = Math.max(1, Math.round(R.Th * k));
            const tc = new OffscreenCanvas(sw, sh), tg = tc.getContext('2d');
            tg.imageSmoothingQuality = 'high'; tg.drawImage(R.canvas, 0, 0, sw, sh);
            thumb = await tc.convertToBlob({ type: 'image/jpeg', quality: 0.7 });
        }

        let blob;
        const q = Math.min(100, Math.max(1, opts.quality)) / 100;
        if (job.preview) {
            // preview is encoded in the real lossy format so artefacts are visible; PNG stays lossless
            blob = fmt === 'png' ? await encodeLossy(R.canvas, 'image/png') : await encodeLossy(R.canvas, type, q);
        } else if (fmt === 'png') {
            const lossless = await encodeLossy(R.canvas, 'image/png');
            if (q >= 0.995 || typeof CompressionStream === 'undefined') {
                blob = lossless;
            } else {
                const colors = Math.round(Math.min(256, Math.max(8, 8 + Math.pow(q, 1.4) * 248)));
                const pal = await encodePalettePng(R.ctx.getImageData(0, 0, R.Tw, R.Th), colors, true);
                blob = pal.size < lossless.size ? pal : lossless;
            }
        } else if (opts.targetKB > 0) {
            blob = await encodeToTarget(R.canvas, type, opts.targetKB * 1024);
        } else {
            blob = await encodeLossy(R.canvas, type, q);
        }
        R.canvas.width = R.canvas.height = 0;

        const edited = P.tw !== ow || P.th !== oh || P.fw < 0.9999 || P.fh < 0.9999 || P.rot !== 0 || opts.flipH || opts.flipV
            || hasAdjust(opts.adjust) || (opts.watermark && opts.watermark.type !== 'none');
        return { blob, thumb, width: P.tw, height: P.th, origWidth: ow, origHeight: oh, resized: edited, format: fmt, ms: Math.round(performance.now() - t0) };
    } finally {
        if (owned) bmp.close();
    }
}

/** Feature probe: which output types / filters can this browser actually use? */
async function probe() {
    const out = { jpeg: true, png: true, webp: false, avif: false, blur: false };
    try {
        const c = new OffscreenCanvas(2, 2); const g = c.getContext('2d'); g.fillRect(0, 0, 2, 2);
        out.blur = typeof g.filter === 'string';
        for (const f of ['webp', 'avif']) {
            try { out[f] = (await c.convertToBlob({ type: MIME[f], quality: 0.5 })).type === MIME[f]; } catch (_) { /* unsupported */ }
        }
    } catch (_) { /* no OffscreenCanvas */ out.jpeg = out.png = false; }
    return out;
}

self.onmessage = async (e) => {
    const m = e.data;
    if (m.cmd === 'probe') { self.postMessage({ cmd: 'probe', support: await probe() }); return; }
    if (m.cmd === 'drop') { if (cache.bmp && cache.key.startsWith(m.id + ':')) { cache.bmp.close(); cache.bmp = null; cache.key = ''; } return; }
    try {
        const r = await process(m);
        self.postMessage({ id: m.id, token: m.token, ok: true, ...r });
    } catch (err) {
        self.postMessage({ id: m.id, token: m.token, ok: false, error: String((err && err.message) || err) });
    }
};
