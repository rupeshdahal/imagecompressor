/* CompresslyPro — Image → PDF and PDF → Image, entirely in the browser. Needs cp-utils.js. */
(function () {
    'use strict';
    const CP = window.CP;
    const enc = new TextEncoder();

    /* Page sizes in PDF points (1/72 in). */
    const PAGES = { a4: [595.28, 841.89], a3: [841.89, 1190.55], a5: [419.53, 595.28], letter: [612, 792], legal: [612, 1008] };
    const MM = 72 / 25.4;

    /** Where does the image go on the page? Returns page size + image rect (all in points). */
    function layout(img, o) {
        const rot = img.rot % 180 !== 0;
        const iw = rot ? img.h : img.w, ih = rot ? img.w : img.h;
        const m = (o.margin || 0) * MM;
        let pw, ph;
        if (o.page === 'fit') { pw = iw * 0.75 + 2 * m; ph = ih * 0.75 + 2 * m; }
        else {
            [pw, ph] = PAGES[o.page] || PAGES.a4;
            const land = o.orient === 'landscape' || (o.orient === 'auto' && iw > ih);
            if (land && pw < ph) [pw, ph] = [ph, pw];
            if (!land && pw > ph && o.orient === 'portrait') [pw, ph] = [ph, pw];
        }
        const bw = Math.max(1, pw - 2 * m), bh = Math.max(1, ph - 2 * m);
        let dw, dh;
        if (o.fit === 'cover') { const s = Math.max(bw / iw, bh / ih); dw = iw * s; dh = ih * s; }
        else if (o.fit === 'stretch') { dw = bw; dh = bh; }
        else { const s = Math.min(bw / iw, bh / ih); dw = iw * s; dh = ih * s; }
        return { pw, ph, m, x: m + (bw - dw) / 2, y: m + (bh - dh) / 2, dw, dh, bw, bh };
    }

    async function prepareJpeg(file, rot, maxDim, quality, bg) {
        const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const swap = rot % 180 !== 0;
        let w = swap ? bmp.height : bmp.width, h = swap ? bmp.width : bmp.height;
        const k = maxDim > 0 ? Math.min(1, maxDim / Math.max(w, h)) : 1;
        const tw = Math.max(1, Math.round(w * k)), th = Math.max(1, Math.round(h * k));
        const c = new OffscreenCanvas(tw, th), g = c.getContext('2d');
        g.fillStyle = bg; g.fillRect(0, 0, tw, th);
        g.imageSmoothingQuality = 'high';
        g.translate(tw / 2, th / 2); g.rotate((rot * Math.PI) / 180);
        const dw = swap ? th : tw, dh = swap ? tw : th;
        g.drawImage(bmp, -dw / 2, -dh / 2, dw, dh);
        bmp.close();
        const blob = await c.convertToBlob({ type: 'image/jpeg', quality });
        c.width = c.height = 0;
        return { bytes: new Uint8Array(await blob.arrayBuffer()), w: tw, h: th };
    }

    async function makeThumb(file, rot) {
        const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const swap = rot % 180 !== 0;
        const W = swap ? bmp.height : bmp.width, H = swap ? bmp.width : bmp.height;
        const k = Math.min(1, 160 / Math.max(W, H));
        const c = new OffscreenCanvas(Math.max(1, Math.round(W * k)), Math.max(1, Math.round(H * k)));
        const g = c.getContext('2d');
        g.imageSmoothingQuality = 'high';
        g.translate(c.width / 2, c.height / 2); g.rotate((rot * Math.PI) / 180);
        const dw = swap ? c.height : c.width, dh = swap ? c.width : c.height;
        g.drawImage(bmp, -dw / 2, -dh / 2, dw, dh);
        bmp.close();
        return URL.createObjectURL(await c.convertToBlob({ type: 'image/jpeg', quality: 0.75 }));
    }

    function hexToRgb(hex) {
        const n = parseInt(hex.slice(1), 16);
        return [((n >> 16) & 255) / 255, ((n >> 8) & 255) / 255, (n & 255) / 255];
    }

    /** Hand-written PDF 1.4 writer: one page per image, JPEG embedded as-is (DCTDecode). */
    function buildPdf(pages, title) {
        const parts = []; const offsets = []; let pos = 0;
        const push = (x) => { const b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); pos += b.length; };
        const obj = (n, body) => { offsets[n] = pos; push(`${n} 0 obj\n`); push(body); push('\nendobj\n'); };
        const num = (v) => (Math.round(v * 100) / 100).toString();

        push('%PDF-1.4\n%\xE2\xE3\xCF\xD3\n');
        const kids = pages.map((_, i) => `${4 + i * 3} 0 R`).join(' ');
        obj(1, '<< /Type /Catalog /Pages 2 0 R >>');
        obj(2, `<< /Type /Pages /Kids [${kids}] /Count ${pages.length} >>`);
        obj(3, `<< /Producer (CompresslyPro) /Title (${(title || 'Images').replace(/[()\\]/g, '')}) >>`);
        pages.forEach((p, i) => {
            const pageN = 4 + i * 3, contN = pageN + 1, imgN = pageN + 2;
            const L = p.layout, [r, g, b] = p.bg;
            const content = `q ${r.toFixed(3)} ${g.toFixed(3)} ${b.toFixed(3)} rg 0 0 ${num(L.pw)} ${num(L.ph)} re f Q\n`
                + `q ${num(L.m)} ${num(L.m)} ${num(L.bw)} ${num(L.bh)} re W n ${num(L.dw)} 0 0 ${num(L.dh)} ${num(L.x)} ${num(L.y)} cm /Im0 Do Q`;
            obj(pageN, `<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${num(L.pw)} ${num(L.ph)}] /Resources << /XObject << /Im0 ${imgN} 0 R >> >> /Contents ${contN} 0 R >>`);
            obj(contN, `<< /Length ${content.length} >>\nstream\n${content}\nendstream`);
            offsets[imgN] = pos;
            push(`${imgN} 0 obj\n<< /Type /XObject /Subtype /Image /Width ${p.w} /Height ${p.h} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ${p.bytes.length} >>\nstream\n`);
            push(p.bytes); push('\nendstream\nendobj\n');
        });
        const total = 4 + pages.length * 3;
        const xref = pos;
        let x = `xref\n0 ${total}\n0000000000 65535 f \n`;
        for (let n = 1; n < total; n++) x += String(offsets[n]).padStart(10, '0') + ' 00000 n \n';
        push(x);
        push(`trailer\n<< /Size ${total} /Root 1 0 R /Info 3 0 R >>\nstartxref\n${xref}\n%%EOF`);
        return new Blob(parts, { type: 'application/pdf' });
    }

    /* ═════════════════ Image → PDF ═════════════════ */
    const FILES = new Map();
    let uid = 0;

    window.imgToPdf = function () {
        return {
            items: [], notice: '', dragging: false, busy: false, progress: 0,
            opts: { page: 'a4', orient: 'auto', margin: 10, fit: 'contain', quality: 85, maxDim: 2400, bg: '#ffffff' },
            result: null, resultUrl: '', resultSize: 0,

            get hasItems() { return this.items.length > 0; },
            fmt: CP.fmtBytes,
            track(v, min, max) { const p = Math.max(0, Math.min(100, ((v - min) / (max - min)) * 100)); return `background:linear-gradient(to right,#f59e0b ${p}%,#e5e7eb ${p}%)`; },

            async addFiles(list) {
                let skipped = 0;
                for (const f of [...list]) {
                    if (!/^image\//.test(f.type) || f.size === 0 || f.size > 100 * 1048576 || this.items.length >= 100) { skipped++; continue; }
                    try {
                        const probe = await createImageBitmap(f, { imageOrientation: 'from-image' });
                        const w = probe.width, h = probe.height; probe.close();
                        const thumb = await makeThumb(f, 0);
                        const id = ++uid; FILES.set(id, f);
                        this.items.push({ id, name: f.name, size: f.size, w, h, rot: 0, thumb });
                    } catch (_) { skipped++; }
                }
                this.notice = skipped ? `${skipped} file${skipped > 1 ? 's were' : ' was'} skipped (not a readable image).` : '';
                this.invalidate();
            },
            onDrop(e) { this.dragging = false; this.addFiles(e.dataTransfer.files); },
            onPick(e) { this.addFiles(e.target.files); e.target.value = ''; },

            move(i, d) { const j = i + d; if (j < 0 || j >= this.items.length) return; const a = this.items; [a[i], a[j]] = [a[j], a[i]]; this.invalidate(); },
            async rotate(it) {
                it.rot = (it.rot + 90) % 360; this.invalidate();
                const old = it.thumb; it.thumb = await makeThumb(FILES.get(it.id), it.rot); URL.revokeObjectURL(old);
            },
            remove(i) { const it = this.items[i]; URL.revokeObjectURL(it.thumb); FILES.delete(it.id); this.items.splice(i, 1); this.invalidate(); },
            clear() { [...this.items].forEach((it) => { URL.revokeObjectURL(it.thumb); FILES.delete(it.id); }); this.items = []; this.invalidate(); },
            invalidate() { if (this.resultUrl) URL.revokeObjectURL(this.resultUrl); this.result = null; this.resultUrl = ''; },

            /** Live page preview geometry: percentages of the page (area = margin box, img = placement inside it). */
            pageBox(it) {
                const L = layout(it, this.opts);
                return {
                    aspect: L.pw / L.ph,
                    area: { l: L.m / L.pw * 100, t: L.m / L.ph * 100, w: L.bw / L.pw * 100, h: L.bh / L.ph * 100 },
                    img: { l: (L.x - L.m) / L.bw * 100, t: (L.ph - L.y - L.dh - L.m) / L.bh * 100, w: L.dw / L.bw * 100, h: L.dh / L.bh * 100 },
                };
            },
            pageStyle(it) { return `aspect-ratio:${this.pageBox(it).aspect.toFixed(4)};background:${this.opts.bg}`; },
            areaStyle(it) { const a = this.pageBox(it).area; return `position:absolute;left:${a.l}%;top:${a.t}%;width:${a.w}%;height:${a.h}%;overflow:hidden`; },
            imgStyle(it) { const i = this.pageBox(it).img; return `position:absolute;left:${i.l}%;top:${i.t}%;width:${i.w}%;height:${i.h}%;object-fit:fill`; },

            async build() {
                if (!this.items.length || this.busy) return;
                this.busy = true; this.progress = 0; this.invalidate();
                try {
                    const bg = hexToRgb(this.opts.bg), pages = [];
                    for (let i = 0; i < this.items.length; i++) {
                        const it = this.items[i];
                        const j = await prepareJpeg(FILES.get(it.id), it.rot, this.opts.maxDim, this.opts.quality / 100, this.opts.bg);
                        pages.push({ bytes: j.bytes, w: j.w, h: j.h, bg, layout: layout(it, this.opts) });
                        this.progress = Math.round(((i + 1) / this.items.length) * 100);
                        await new Promise((r) => setTimeout(r));
                    }
                    this.result = buildPdf(pages, CP.baseName(this.items[0].name));
                    this.resultSize = this.result.size;
                    this.resultUrl = URL.createObjectURL(this.result);
                } catch (e) { this.notice = 'Could not build the PDF: ' + (e.message || e); }
                finally { this.busy = false; }
            },
            download() {
                if (!this.result) return;
                CP.download(this.result, `compressly-${CP.stamp()}.pdf`);
                const orig = this.items.reduce((n, it) => n + (FILES.get(it.id) ? FILES.get(it.id).size : 0), 0);
                CP.track([{ action: 'img_to_pdf', original_format: 'image', output_format: 'pdf', original_size: orig, compressed_size: this.result.size, quality: this.opts.quality, width: 0, height: 0 }]);
            },
        };
    };

    /* ═════════════════ PDF → Image ═════════════════ */
    let pdfjsPromise = null;
    function loadPdfJs() {
        if (window.pdfjsLib) return Promise.resolve(window.pdfjsLib);
        if (pdfjsPromise) return pdfjsPromise;
        pdfjsPromise = new Promise((resolve, reject) => {
            const s = document.createElement('script');
            s.src = '/vendor/pdfjs/pdf.min.js';
            s.onload = () => { window.pdfjsLib.GlobalWorkerOptions.workerSrc = '/vendor/pdfjs/pdf.worker.min.js'; resolve(window.pdfjsLib); };
            s.onerror = () => reject(new Error('Could not load the PDF engine.'));
            document.head.appendChild(s);
        });
        return pdfjsPromise;
    }

    const MIME = { jpg: 'image/jpeg', png: 'image/png', webp: 'image/webp' };

    window.pdfToImg = function () {
        let doc = null;
        return {
            file: null, name: '', pages: [], busy: false, loading: false, notice: '', progress: 0, dragging: false, zipping: false,
            opts: { format: 'jpg', dpi: 150, quality: 90 },
            previewN: 1, previewUrl: '', previewBusy: false, previewSize: 0, previewDims: '',
            results: [], _t: null, _tok: 0,

            get selectedCount() { return this.pages.filter((p) => p.on).length; },
            fmt: CP.fmtBytes,
            track(v, min, max) { const p = Math.max(0, Math.min(100, ((v - min) / (max - min)) * 100)); return `background:linear-gradient(to right,#ef4444 ${p}%,#e5e7eb ${p}%)`; },

            async open(file) {
                if (!file) return;
                if (!/pdf$/i.test(file.type) && !/\.pdf$/i.test(file.name)) { this.notice = 'Please choose a PDF file.'; return; }
                if (file.size > 200 * 1048576) { this.notice = 'That PDF is over 200 MB.'; return; }
                this.reset(); this.loading = true; this.notice = '';
                try {
                    const lib = await loadPdfJs();
                    doc = await lib.getDocument({ data: await file.arrayBuffer() }).promise;
                    this.file = file; this.name = file.name;
                    this.pages = Array.from({ length: doc.numPages }, (_, i) => ({ n: i + 1, on: true, thumb: '' }));
                    this.previewN = 1;
                    this.loading = false;
                    this.schedulePreview(0);
                    this.thumbs();
                } catch (e) {
                    this.loading = false;
                    this.notice = e && e.name === 'PasswordException' ? 'This PDF is password-protected. Remove the password and try again.' : 'Could not read this PDF (' + ((e && e.message) || 'unknown error') + ').';
                }
            },
            onDrop(e) { this.dragging = false; this.open(e.dataTransfer.files[0]); },
            onPick(e) { this.open(e.target.files[0]); e.target.value = ''; },

            async renderPage(n, scale, type, quality) {
                const page = await doc.getPage(n);
                let vp = page.getViewport({ scale });
                const px = vp.width * vp.height;
                if (px > 50e6) vp = page.getViewport({ scale: scale * Math.sqrt(50e6 / px) });     // safety cap ≈ 50 MP
                const c = document.createElement('canvas');
                c.width = Math.ceil(vp.width); c.height = Math.ceil(vp.height);
                const g = c.getContext('2d');
                if (type !== 'image/png') { g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); }
                await page.render({ canvasContext: g, viewport: vp, background: type === 'image/png' ? 'rgba(0,0,0,0)' : '#ffffff' }).promise;
                page.cleanup();
                const blob = await new Promise((res) => c.toBlob(res, type, quality));
                const dims = c.width + '×' + c.height;
                c.width = c.height = 0;
                return { blob, dims };
            },

            async thumbs() {
                const my = doc;
                for (const p of this.pages) {
                    if (doc !== my) return;
                    try { const r = await this.renderPage(p.n, 0.25, 'image/jpeg', 0.6); if (doc === my) p.thumb = URL.createObjectURL(r.blob); } catch (_) { /* skip */ }
                }
            },

            schedulePreview(d) { clearTimeout(this._t); this._t = setTimeout(() => this.refreshPreview(), d == null ? 200 : d); },
            async refreshPreview() {
                if (!doc) return;
                const tok = ++this._tok; this.previewBusy = true;
                try {
                    const o = this.opts;
                    const r = await this.renderPage(this.previewN, o.dpi / 72, MIME[o.format], o.quality / 100);
                    if (tok !== this._tok) return;
                    if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                    this.previewUrl = URL.createObjectURL(r.blob); this.previewSize = r.blob.size; this.previewDims = r.dims;
                } catch (_) { /* ignore */ } finally { if (tok === this._tok) this.previewBusy = false; }
            },
            pick(n) { this.previewN = n; this.schedulePreview(0); },
            selectAll(on) { this.pages.forEach((p) => (p.on = on)); },
            onOpts() { this.results.forEach((r) => URL.revokeObjectURL(r.url)); this.results = []; this.schedulePreview(); },

            async convert() {
                if (!doc || this.busy || !this.selectedCount) return;
                this.busy = true; this.progress = 0; this.results.forEach((r) => URL.revokeObjectURL(r.url)); this.results = [];
                const o = this.opts, sel = this.pages.filter((p) => p.on), base = CP.baseName(this.name);
                try {
                    for (let i = 0; i < sel.length; i++) {
                        const r = await this.renderPage(sel[i].n, o.dpi / 72, MIME[o.format], o.quality / 100);
                        const pad = String(doc.numPages).length;
                        this.results.push({ n: sel[i].n, name: `${base}-page-${String(sel[i].n).padStart(pad, '0')}.${o.format}`, blob: r.blob, url: URL.createObjectURL(r.blob), size: r.blob.size, dims: r.dims });
                        this.progress = Math.round(((i + 1) / sel.length) * 100);
                    }
                } catch (e) { this.notice = 'Conversion failed: ' + (e.message || e); }
                finally { this.busy = false; }
            },
            dl(r) { CP.download(r.blob, r.name); this.report([r]); },
            report(list) {
                const o = this.opts, per = this.file ? Math.round(this.file.size / Math.max(1, doc ? doc.numPages : 1)) : 0;
                CP.track(list.map((r) => ({ action: 'pdf_to_img', original_format: 'pdf', output_format: o.format, original_size: per, compressed_size: r.size, quality: o.quality, width: 0, height: 0 })));
            },
            async zip() {
                this.zipping = true;
                try { CP.download(await CP.makeZip(this.results.map((r) => ({ name: r.name, blob: r.blob }))), `${CP.baseName(this.name)}-images-${CP.stamp()}.zip`); this.report(this.results); }
                finally { this.zipping = false; }
            },
            reset() {
                doc = null; this.pages.forEach((p) => p.thumb && URL.revokeObjectURL(p.thumb));
                this.results.forEach((r) => URL.revokeObjectURL(r.url));
                if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                this.file = null; this.name = ''; this.pages = []; this.results = []; this.previewUrl = ''; this.notice = ''; this.progress = 0;
            },
        };
    };
})();
