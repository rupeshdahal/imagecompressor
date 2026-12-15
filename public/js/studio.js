/* CompresslyPro Studio — client-side image editor / compressor / converter (Alpine component).
 * Heavy lifting runs in studio.worker.js. Files never leave the device. Needs cp-utils.js. */
(function () {
    'use strict';

    const CP = window.CP;
    const MAX_FILES = 100;
    const MAX_BYTES = 100 * 1024 * 1024;
    const ACCEPT_TYPE = /^image\/(jpeg|png|webp|gif|avif|bmp|heic|heif)$/i;
    const ACCEPT_EXT = /\.(jpe?g|png|webp|gif|avif|bmp|heic|heif)$/i;
    const EXT = { jpeg: 'jpg', png: 'png', webp: 'webp', avif: 'avif' };

    /* Non-reactive stores (Alpine proxies would break structured clone of File/Blob/ImageBitmap). */
    const FILES = new Map();   // id -> File
    const OUTS = new Map();    // id -> Blob
    const store = { logo: null, origUrl: '', origId: 0 };
    let uid = 0;

    /* ── worker pool (+ one dedicated preview worker with a decode cache) ── */
    const pool = { workers: [], idle: [], queue: [], handlers: new Map(), support: null, ready: null };
    const pv = { w: null, busy: false, pending: null, cb: null };

    function spawn(url) { return new Worker(url); }

    function initPool() {
        if (pool.ready) return pool.ready;
        const n = Math.max(1, Math.min(4, (navigator.hardwareConcurrency || 4) - 1));
        const url = window.__studioWorkerUrl || '/js/studio.worker.js';
        pool.ready = new Promise((resolve) => {
            let probed = false;
            const fail = () => { if (!probed) { probed = true; pool.support = { jpeg: false, png: false, webp: false, avif: false, blur: false }; resolve(pool.support); } };
            for (let i = 0; i < n; i++) {
                const w = spawn(url);
                w.onmessage = (e) => {
                    const m = e.data;
                    if (m.cmd === 'probe') { if (!probed) { probed = true; pool.support = m.support; resolve(m.support); } return; }
                    const key = m.id + ':' + m.token;
                    const h = pool.handlers.get(key);
                    pool.idle.push(w);
                    if (h) { pool.handlers.delete(key); h(m); }
                    pump();
                };
                w.onerror = fail;
                pool.workers.push(w); pool.idle.push(w);
            }
            pool.workers[0].postMessage({ cmd: 'probe' });

            pv.w = spawn(url);
            pv.w.onmessage = (e) => {
                const cb = pv.cb; pv.cb = null; pv.busy = false;
                if (cb) cb(e.data);
                if (pv.pending) { const p = pv.pending; pv.pending = null; startPreview(p.msg, p.cb); }
            };
        });
        return pool.ready;
    }

    function pump() {
        while (pool.idle.length && pool.queue.length) {
            const w = pool.idle.pop();
            const job = pool.queue.shift();
            pool.handlers.set(job.msg.id + ':' + job.msg.token, job.cb);
            w.postMessage(job.msg);
        }
    }

    function runJob(msg) {
        return new Promise((resolve) => {
            pool.queue = pool.queue.filter((j) => j.msg.id !== msg.id);   // drop stale queued job for same item
            pool.queue.push({ msg, cb: resolve });
            pump();
        });
    }

    function startPreview(msg, cb) { pv.busy = true; pv.cb = cb; pv.w.postMessage(msg); }
    function runPreview(msg) {
        return new Promise((resolve) => {
            if (pv.busy) { if (pv.pending) pv.pending.cb(null); pv.pending = { msg, cb: resolve }; }   // latest wins
            else startPreview(msg, resolve);
        });
    }

    /* ── helpers ─────────────────────────────────────────────────── */
    async function isAnimatedGif(file) {
        if (!/gif$/i.test(file.type)) return false;
        const b = new Uint8Array(await file.slice(0, 6 * 1048576).arrayBuffer());
        let n = 0;
        for (let i = 0; i < b.length - 3; i++) if (b[i] === 0x00 && b[i + 1] === 0x21 && b[i + 2] === 0xF9 && b[i + 3] === 0x04 && ++n > 1) return true;
        return false;
    }

    const DEFAULTS = () => ({
        format: 'auto', quality: 78, targetOn: false, targetKB: 200, bg: '#ffffff',
        resize: { mode: 'none', percent: 50, w: 0, h: 0, fit: 'stretch', noUpscale: true, lock: true, fillBg: false },
        crop: { aspect: 'none', rw: 16, rh: 9, zoom: 1, x: 0.5, y: 0.5, swapAspect: false },
        rotate: 0, flipH: false, flipV: false,
        adjust: { brightness: 100, contrast: 100, saturation: 100, grayscale: 0, sepia: 0, blur: 0, sharpen: 0 },
        watermark: { type: 'none', text: '© Your Name', font: 'Arial', size: 6, logoSize: 20, color: '#ffffff', opacity: 60, pos: 'br', rotate: 0, tile: false, bold: true, italic: false, shadow: true, margin: 3 },
    });

    /* ── Alpine component ────────────────────────────────────────── */
    window.studio = function (cfg) {
        cfg = cfg || {};
        return {
            items: [],
            selectedId: null,
            dragging: false,
            notice: '',
            support: { jpeg: true, png: true, webp: true, avif: false, blur: true },
            settings: DEFAULTS(),
            _sent: new Set(),
            preset: 'balanced',
            tab: cfg.tab || 'export',
            showUrl: !!cfg.url,
            urlValue: '',
            urlBusy: false,
            compareId: null,
            sliderPos: 50,
            zipping: false,
            preview: { url: '', w: 0, h: 0, busy: false, showOriginal: false, origUrl: '' },
            logoName: '',
            _tFull: null, _tPrev: null, _token: 0, _ptoken: 0,

            async initStudio() {
                this.support = await initPool();
                if (cfg.format && this.support[cfg.format] !== false) this.settings.format = cfg.format;
                if (cfg.resize && cfg.resize !== 'none') this.settings.resize.mode = cfg.resize;
                if (cfg.wm && cfg.wm !== 'none') this.settings.watermark.type = cfg.wm;
                document.addEventListener('paste', (e) => {
                    if (!this.isActive()) return;
                    const files = [...(e.clipboardData?.files || [])].filter((f) => f.type.startsWith('image/'));
                    if (files.length) { e.preventDefault(); this.addFiles(files); }
                });
                window.addEventListener('beforeunload', (e) => { if (this.items.some((i) => i.status === 'working' || i.status === 'queued')) { e.preventDefault(); e.returnValue = ''; } });
            },

            /* ---------- derived ---------- */
            get hasItems() { return this.items.length > 0; },
            get doneItems() { return this.items.filter((i) => i.status === 'done'); },
            get busy() { return this.items.some((i) => i.status === 'queued' || i.status === 'working'); },
            get totalOrig() { return this.doneItems.reduce((s, i) => s + i.origSize, 0); },
            get totalOut() { return this.doneItems.reduce((s, i) => s + i.outSize, 0); },
            get totalSaved() { return Math.max(0, this.totalOrig - this.totalOut); },
            get totalPct() { return this.totalOrig ? Math.round((1 - this.totalOut / this.totalOrig) * 100) : 0; },
            get progress() { return this.items.length ? Math.round((this.items.filter((i) => i.status === 'done' || i.status === 'error').length / this.items.length) * 100) : 0; },
            get compareItem() { return this.items.find((i) => i.id === this.compareId) || null; },
            get selected() { return this.items.find((i) => i.id === this.selectedId) || null; },
            get qualityLabel() {
                const f = this.settings.format, q = this.settings.quality;
                if (f === 'png') return q >= 100 ? 'Lossless PNG' : `Palette PNG · ${Math.round(8 + Math.pow(q / 100, 1.4) * 248)} colors`;
                return q >= 90 ? 'Near-lossless' : q >= 70 ? 'Balanced' : q >= 45 ? 'Small' : 'Smallest';
            },
            get editCount() {
                const s = this.settings, d = DEFAULTS();
                let n = 0;
                if (s.resize.mode !== 'none') n++;
                if (s.crop.aspect !== 'none' || s.crop.zoom > 1) n++;
                if (s.rotate || s.flipH || s.flipV) n++;
                if (JSON.stringify(s.adjust) !== JSON.stringify(d.adjust)) n++;
                if (s.watermark.type !== 'none') n++;
                return n;
            },
            fmt: CP.fmtBytes,
            isActive() { const root = document.querySelector('[x-data="toolTabs()"]'); return !root || !root._x_dataStack || root._x_dataStack[0].activeTab === 'studio'; },
            track(v, min, max) { const p = Math.max(0, Math.min(100, ((v - min) / (max - min)) * 100)); return `background:linear-gradient(to right,#6366f1 ${p}%,#e5e7eb ${p}%)`; },

            /* ---------- ingest ---------- */
            async addFiles(list) {
                const files = [...list];
                let skipped = 0;
                for (const f of files) {
                    if (this.items.length >= MAX_FILES) { skipped++; continue; }
                    if (!(ACCEPT_TYPE.test(f.type) || ACCEPT_EXT.test(f.name)) || f.size > MAX_BYTES || f.size === 0) { skipped++; continue; }
                    const id = ++uid;
                    FILES.set(id, f);
                    this.items.push({
                        id, name: f.name, origSize: f.size, origType: f.type || '', status: 'queued', error: '', animated: false,
                        outSize: 0, outUrl: '', thumb: '', width: 0, height: 0, origW: 0, origH: 0, outName: '', outFmt: '', kept: false, ms: 0,
                    });
                    isAnimatedGif(f).then((a) => { const it = this.items.find((x) => x.id === id); if (it && a) { it.animated = true; this.onSettingsChanged(); } });
                    if (!this.selectedId) this.select(id);
                }
                this.notice = skipped ? `${skipped} file${skipped > 1 ? 's were' : ' was'} skipped (unsupported type, empty, over 100 MB, or over the ${MAX_FILES}-file limit).` : '';
                this.processAll(false);
            },

            async addFromUrl() {
                const raw = this.urlValue.trim();
                if (!raw) return;
                let u;
                try { u = new URL(raw); if (!/^https?:$/.test(u.protocol)) throw 0; } catch (_) { this.notice = 'Enter a valid http(s) image link.'; return; }
                this.urlBusy = true; this.notice = '';
                try {
                    const res = await fetch(u.href, { mode: 'cors', credentials: 'omit' });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const blob = await res.blob();
                    if (!blob.type.startsWith('image/')) throw new Error('not-image');
                    const name = decodeURIComponent(u.pathname.split('/').pop() || '') || 'image';
                    const ext = (blob.type.split('/')[1] || 'jpg').replace('jpeg', 'jpg').replace(/\+.*/, '');
                    await this.addFiles([new File([blob], /\.[a-z0-9]{2,5}$/i.test(name) ? name : name + '.' + ext, { type: blob.type })]);
                    this.urlValue = '';
                } catch (err) {
                    this.notice = err.message === 'not-image'
                        ? 'That link is not an image.'
                        : 'Your browser could not fetch that link (the site blocks cross-origin downloads). Save the image to your device and drop it here instead — nothing is sent through our servers.';
                } finally { this.urlBusy = false; }
            },

            onDrop(e) { this.dragging = false; this.addFiles(e.dataTransfer.files); },
            onPick(e) { this.addFiles(e.target.files); e.target.value = ''; },

            /* ---------- options sent to the worker ---------- */
            buildOpts() {
                const s = this.settings;
                const wm = Object.assign({}, s.watermark);
                wm.size = wm.type === 'image' ? wm.logoSize : wm.size;
                wm.logo = wm.type === 'image' ? store.logo : null;
                if (wm.type === 'image' && !store.logo) wm.type = 'none';
                return {
                    format: s.format, quality: s.quality, targetKB: s.targetOn ? s.targetKB : 0, bg: s.bg,
                    resize: Object.assign({}, s.resize), crop: Object.assign({}, s.crop),
                    rotate: s.rotate, flipH: s.flipH, flipV: s.flipV,
                    adjust: Object.assign({}, s.adjust), watermark: wm,
                };
            },

            /* ---------- processing ---------- */
            processAll(all) {
                for (const it of this.items) if (all || it.status === 'queued') this.run(it, ++this._token);
            },

            async run(it, token) {
                const f = FILES.get(it.id);
                if (!f) return;
                it.status = 'queued'; it.error = '';
                it._tok = token;
                const opts = this.buildOpts();

                // Animated GIFs can't be re-encoded by the browser without losing frames: keep as-is unless a format is chosen.
                if (it.animated && opts.format === 'auto') {
                    OUTS.set(it.id, f);
                    if (it.outUrl) URL.revokeObjectURL(it.outUrl);
                    it.outUrl = URL.createObjectURL(f); it.outSize = f.size; it.kept = true; it.outFmt = 'gif'; it.outName = it.name;
                    it.status = 'done';
                    return;
                }

                const r = await runJob({ id: it.id, token, file: f, thumb: true, opts });
                const cur = this.items.find((x) => x.id === it.id);
                if (!cur || cur._tok !== r.token) return;                 // removed or superseded
                if (!r.ok) {
                    cur.status = 'error';
                    cur.error = /unsupported:/.test(r.error) ? 'Your browser cannot encode this format. Pick another.' : (r.error || 'Could not process this image.');
                    return;
                }
                if (cur.outUrl) URL.revokeObjectURL(cur.outUrl);
                let blob = r.blob, kept = false;
                // Never make a file bigger: keep the original if a plain same-format re-encode did not help.
                if (blob.type === (f.type || '') && !r.resized && blob.size >= f.size) { blob = f; kept = true; }
                OUTS.set(cur.id, blob);
                cur.outUrl = URL.createObjectURL(blob);
                if (r.thumb) { if (cur.thumb) URL.revokeObjectURL(cur.thumb); cur.thumb = URL.createObjectURL(r.thumb); }
                cur.outSize = blob.size; cur.width = r.width; cur.height = r.height; cur.origW = r.origWidth; cur.origH = r.origHeight;
                cur.outFmt = r.format; cur.kept = kept; cur.ms = r.ms;
                cur.outName = CP.baseName(cur.name) + '.' + (kept ? (cur.name.split('.').pop().toLowerCase()) : EXT[r.format]);
                cur.status = 'done';
            },

            /* ---------- live preview ---------- */
            select(id) {
                this.selectedId = id;
                this.preview.showOriginal = false;
                this.schedulePreview(0);
            },

            schedulePreview(delay) {
                clearTimeout(this._tPrev);
                this._tPrev = setTimeout(() => this.refreshPreview(), delay == null ? 90 : delay);
            },

            async refreshPreview() {
                const it = this.selected;
                if (!it) { this.preview.url = ''; return; }
                const f = FILES.get(it.id);
                if (!f) return;
                if (it.animated && this.settings.format === 'auto') { this.preview.url = it.outUrl; this.preview.w = it.width; this.preview.h = it.height; return; }
                const token = ++this._ptoken;
                this.preview.busy = true;
                const r = await runPreview({ id: it.id, token, file: f, cache: true, preview: true, previewMax: 1100, opts: this.buildOpts() });
                if (!r || token !== this._ptoken) return;                 // superseded
                this.preview.busy = false;
                if (!r.ok) { this.preview.url = ''; return; }
                if (this.preview.url) URL.revokeObjectURL(this.preview.url);
                this.preview.url = URL.createObjectURL(r.blob);
                this.preview.w = r.width; this.preview.h = r.height;
                it.origW = r.origWidth; it.origH = r.origHeight;
            },

            toggleOriginal(on) {
                const it = this.selected;
                if (!it) return;
                if (on) {
                    if (store.origId !== it.id) { if (store.origUrl) URL.revokeObjectURL(store.origUrl); store.origUrl = URL.createObjectURL(FILES.get(it.id)); store.origId = it.id; }
                    this.preview.origUrl = store.origUrl;
                }
                this.preview.showOriginal = on;
            },

            /* ---------- settings ---------- */
            onSettingsChanged() {
                this.preset = '';
                this.schedulePreview(70);
                clearTimeout(this._tFull);
                this._tFull = setTimeout(() => {
                    for (const it of this.items) it.status = 'queued';
                    this.processAll(true);
                }, 450);
            },

            applyPreset(p) {
                this.settings.quality = { balanced: 78, small: 55, quality: 92 }[p];
                this.onSettingsChanged();
                this.preset = p;
            },

            setFormat(f) {
                if (f !== 'auto' && this.support[f] === false) return;
                this.settings.format = f;
                const keep = this.preset; this.onSettingsChanged(); this.preset = keep;
            },

            setResizeMode(m) { this.settings.resize.mode = m; this.onSettingsChanged(); },

            /** Lock aspect ratio for exact resize: keep the other side in step with the selected image. */
            onSizeInput(which) {
                const r = this.settings.resize, it = this.selected;
                if (r.lock && it && it.origW && it.origH && r.mode === 'exact') {
                    const ratio = it.origW / it.origH;
                    if (which === 'w' && r.w > 0) r.h = Math.max(1, Math.round(r.w / ratio));
                    if (which === 'h' && r.h > 0) r.w = Math.max(1, Math.round(r.h * ratio));
                }
                this.onSettingsChanged();
            },

            rotate(dir) { this.settings.rotate = (((this.settings.rotate + dir * 90) % 360) + 360) % 360; this.onSettingsChanged(); },
            flip(axis) { this.settings[axis] = !this.settings[axis]; this.onSettingsChanged(); },
            resetCrop() { Object.assign(this.settings.crop, DEFAULTS().crop); this.settings.rotate = 0; this.settings.flipH = false; this.settings.flipV = false; this.onSettingsChanged(); },
            resetAdjust() { Object.assign(this.settings.adjust, DEFAULTS().adjust); this.onSettingsChanged(); },
            resetAll() { const keep = { format: this.settings.format, quality: this.settings.quality }; this.settings = Object.assign(DEFAULTS(), keep); store.logo = null; this.logoName = ''; this.onSettingsChanged(); },

            async pickLogo(e) {
                const f = e.target.files && e.target.files[0];
                e.target.value = '';
                if (!f) return;
                try {
                    if (store.logo) store.logo.close();
                    store.logo = await createImageBitmap(f);
                    this.logoName = f.name;
                    this.settings.watermark.type = 'image';
                    this.onSettingsChanged();
                } catch (_) { this.notice = 'Could not read that logo image.'; }
            },

            /* ---------- actions ---------- */
            saved(it) { return it.origSize ? Math.round((1 - it.outSize / it.origSize) * 100) : 0; },
            dl(it) { const b = OUTS.get(it.id); if (b) { CP.download(b, it.outName); this.report([it]); } },

            /* Anonymous numbers only; once per distinct result. */
            report(list) {
                const s = this.settings, many = list.length > 1, ev = [];
                for (const it of list) {
                    const key = `${it.id}:${it.outSize}:${it.outFmt}`;
                    if (this._sent.has(key)) continue;
                    this._sent.add(key);
                    const from = (it.origType.split('/')[1] || it.name.split('.').pop() || 'unknown').toLowerCase().replace('jpeg', 'jpg').replace(/[^a-z0-9]/g, '').slice(0, 10) || 'unknown';
                    const to = (it.kept ? from : (it.outFmt || from)).replace('jpeg', 'jpg').replace(/[^a-z0-9]/g, '').slice(0, 10) || from;
                    const action = cfg.url ? 'url_compress' : many ? 'batch' : s.watermark.type !== 'none' ? 'watermark'
                        : s.resize.mode !== 'none' ? 'resize' : to !== from ? 'convert' : 'compress';
                    ev.push({ action, original_format: from, output_format: to, original_size: it.origSize, compressed_size: it.outSize, quality: Math.round(s.quality), width: it.width, height: it.height });
                }
                CP.track(ev);
            },
            remove(it) {
                if (it.outUrl) URL.revokeObjectURL(it.outUrl);
                if (it.thumb) URL.revokeObjectURL(it.thumb);
                FILES.delete(it.id); OUTS.delete(it.id);
                if (pv.w) pv.w.postMessage({ cmd: 'drop', id: it.id });
                this.items = this.items.filter((x) => x.id !== it.id);
                if (this.compareId === it.id) this.compareId = null;
                if (this.selectedId === it.id) { this.selectedId = null; if (this.items.length) this.select(this.items[0].id); else { this.preview.url = ''; } }
            },
            clearAll() { [...this.items].forEach((i) => this.remove(i)); this.notice = ''; },
            retry(it) { this.run(it, ++this._token); },

            openCompare(it) {
                if (store.origId !== it.id) { if (store.origUrl) URL.revokeObjectURL(store.origUrl); store.origUrl = URL.createObjectURL(FILES.get(it.id)); store.origId = it.id; }
                this.preview.origUrl = store.origUrl;
                this.sliderPos = 50; this.compareId = it.id;
            },
            closeCompare() { this.compareId = null; },
            dragSlider(e) {
                const r = e.currentTarget.getBoundingClientRect();
                const move = (ev) => { const x = (ev.touches ? ev.touches[0].clientX : ev.clientX) - r.left; this.sliderPos = Math.min(100, Math.max(0, (x / r.width) * 100)); };
                move(e);
                const up = () => { window.removeEventListener('pointermove', move); window.removeEventListener('pointerup', up); };
                window.addEventListener('pointermove', move); window.addEventListener('pointerup', up);
            },

            async downloadAll() {
                const list = this.doneItems;
                if (!list.length) return;
                if (list.length === 1) { this.dl(list[0]); return; }
                this.zipping = true;
                try {
                    const names = CP.uniqueNames(list.map((it) => it.outName));
                    const zip = await CP.makeZip(list.map((it, i) => ({ name: names[i], blob: OUTS.get(it.id) })));
                    CP.download(zip, `compressly-${CP.stamp()}.zip`);
                    this.report(list);
                } finally { this.zipping = false; }
            },
        };
    };
})();
