/* CompresslyPro Studio — client-side compress + convert (Alpine component).
 * Heavy lifting runs in studio.worker.js. Files never leave the device. */
(function () {
    'use strict';

    const MAX_FILES = 100;
    const MAX_BYTES = 100 * 1024 * 1024;
    const ACCEPT = /^image\/(jpeg|png|webp|gif|avif|bmp|heic|heif|svg\+xml)$/i;
    const EXT = { jpeg: 'jpg', png: 'png', webp: 'webp', avif: 'avif' };

    /* Non-reactive stores (Alpine proxies would break structured clone of File/Blob). */
    const FILES = new Map();   // id -> File
    const OUTS  = new Map();   // id -> Blob
    let uid = 0;

    /* ── worker pool ─────────────────────────────────────────────── */
    const pool = { workers: [], idle: [], queue: [], handlers: new Map(), support: null, ready: null };

    function initPool() {
        if (pool.ready) return pool.ready;
        const n = Math.max(1, Math.min(4, (navigator.hardwareConcurrency || 4) - 1));
        const url = window.__studioWorkerUrl || '/js/studio.worker.js';
        pool.ready = new Promise((resolve) => {
            let probed = false;
            for (let i = 0; i < n; i++) {
                const w = new Worker(url);
                w.onmessage = (e) => {
                    const m = e.data;
                    if (m.cmd === 'probe') {
                        if (!probed) { probed = true; pool.support = m.support; resolve(m.support); }
                        return;
                    }
                    const key = m.id + ':' + m.token;
                    const h = pool.handlers.get(key);
                    pool.idle.push(w);
                    if (h) { pool.handlers.delete(key); h(m); }
                    pump();
                };
                w.onerror = () => { if (!probed) { probed = true; pool.support = { jpeg: false, png: false, webp: false, avif: false }; resolve(pool.support); } };
                pool.workers.push(w);
                pool.idle.push(w);
            }
            pool.workers[0].postMessage({ cmd: 'probe' });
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
            // drop any stale queued job for the same item
            pool.queue = pool.queue.filter((j) => j.msg.id !== msg.id);
            pool.queue.push({ msg, cb: resolve });
            pump();
        });
    }

    /* ── helpers ─────────────────────────────────────────────────── */
    function crcTable() {
        const t = new Uint32Array(256);
        for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; }
        return t;
    }
    const CRC = crcTable();
    function crc32(buf) { let c = 0xFFFFFFFF; for (let i = 0; i < buf.length; i++) c = CRC[(c ^ buf[i]) & 0xFF] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }

    async function makeZip(entries) {               // entries: [{name, blob}] — STORE (images are already compressed)
        const enc = new TextEncoder();
        const parts = [], central = [];
        let offset = 0;
        const now = new Date();
        const dosTime = (now.getHours() << 11) | (now.getMinutes() << 5) | (now.getSeconds() >> 1);
        const dosDate = ((now.getFullYear() - 1980) << 9) | ((now.getMonth() + 1) << 5) | now.getDate();
        for (const e of entries) {
            const data = new Uint8Array(await e.blob.arrayBuffer());
            const name = enc.encode(e.name);
            const crc = crc32(data);
            const lh = new DataView(new ArrayBuffer(30));
            lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x0800, true);
            lh.setUint16(8, 0, true); lh.setUint16(10, dosTime, true); lh.setUint16(12, dosDate, true);
            lh.setUint32(14, crc, true); lh.setUint32(18, data.length, true); lh.setUint32(22, data.length, true);
            lh.setUint16(26, name.length, true); lh.setUint16(28, 0, true);
            parts.push(lh.buffer, name, data);
            const ch = new DataView(new ArrayBuffer(46));
            ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x0800, true);
            ch.setUint16(10, 0, true); ch.setUint16(12, dosTime, true); ch.setUint16(14, dosDate, true);
            ch.setUint32(16, crc, true); ch.setUint32(20, data.length, true); ch.setUint32(24, data.length, true);
            ch.setUint16(28, name.length, true); ch.setUint32(42, offset, true);
            central.push(ch.buffer, name);
            offset += 30 + name.length + data.length;
        }
        let csize = 0; for (let i = 0; i < central.length; i++) csize += central[i].byteLength;
        const end = new DataView(new ArrayBuffer(22));
        end.setUint32(0, 0x06054b50, true); end.setUint16(8, entries.length, true); end.setUint16(10, entries.length, true);
        end.setUint32(12, csize, true); end.setUint32(16, offset, true);
        return new Blob([...parts, ...central, end.buffer], { type: 'application/zip' });
    }

    function fmtBytes(b) {
        if (!b && b !== 0) return '';
        if (b < 1024) return b + ' B';
        if (b < 1048576) return (b / 1024).toFixed(b < 10240 ? 1 : 0) + ' KB';
        return (b / 1048576).toFixed(2) + ' MB';
    }

    function download(blob, name) {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob); a.download = name;
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 4000);
    }

    function baseName(n) { return n.replace(/\.[^.]+$/, '') || 'image'; }

    /* ── Alpine component ────────────────────────────────────────── */
    window.studio = function () {
        return {
            items: [],
            dragging: false,
            notice: '',
            support: { jpeg: true, png: true, webp: true, avif: false },
            settings: { format: 'auto', quality: 78, maxDim: 0, targetOn: false, targetKB: 200, bg: '#ffffff' },
            preset: 'balanced',
            showAdvanced: false,
            compareId: null,
            sliderPos: 50,
            zipping: false,
            _t: null,
            _token: 0,

            async initStudio() {
                this.support = await initPool();
                if (!this.support.webp && this.settings.format === 'webp') this.settings.format = 'auto';
                document.addEventListener('paste', (e) => {
                    const root = document.querySelector('[x-data="toolTabs()"]');
                    if (root && root._x_dataStack && root._x_dataStack[0].activeTab !== 'studio') return;
                    const files = [...(e.clipboardData?.files || [])].filter((f) => f.type.startsWith('image/'));
                    if (files.length) { e.preventDefault(); this.addFiles(files); }
                });
                window.addEventListener('beforeunload', (e) => { if (this.items.some((i) => i.status === 'working')) { e.preventDefault(); e.returnValue = ''; } });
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
            get qualityLabel() {
                const f = this.settings.format, q = this.settings.quality;
                if (f === 'png') return q >= 100 ? 'Lossless PNG' : `Palette PNG · ${Math.round(8 + Math.pow(q / 100, 1.4) * 248)} colors`;
                return q >= 90 ? 'Near-lossless' : q >= 70 ? 'Balanced' : q >= 45 ? 'Small' : 'Smallest';
            },
            fmt: fmtBytes,

            /* ---------- ingest ---------- */
            async addFiles(list) {
                const files = [...list];
                let skipped = 0;
                for (const f of files) {
                    if (this.items.length >= MAX_FILES) { skipped++; continue; }
                    if (!(ACCEPT.test(f.type) || /\.(jpe?g|png|webp|gif|avif|bmp|heic|heif)$/i.test(f.name)) || f.size > MAX_BYTES || f.size === 0) { skipped++; continue; }
                    const id = ++uid;
                    FILES.set(id, f);
                    this.items.push({
                        id, name: f.name, origSize: f.size, origType: f.type || '', status: 'queued', error: '',
                        outSize: 0, outUrl: '', thumb: '', origUrl: '', width: 0, height: 0, origW: 0, origH: 0, outName: '', outFmt: '', kept: false, ms: 0,
                    });
                }
                this.notice = skipped ? `${skipped} file${skipped > 1 ? 's were' : ' was'} skipped (unsupported type, empty, over 100 MB, or over the ${MAX_FILES}-file limit).` : '';
                this.processAll(false);
            },

            onDrop(e) { this.dragging = false; this.addFiles(e.dataTransfer.files); },
            onPick(e) { this.addFiles(e.target.files); e.target.value = ''; },

            /* ---------- processing ---------- */
            processAll(all) {
                for (const it of this.items) {
                    if (all || it.status === 'queued') { this.run(it, ++this._token, !it.thumb); }
                }
            },

            async run(it, token, wantThumb) {
                const f = FILES.get(it.id);
                if (!f) return;
                it.status = 'queued'; it.error = '';
                const s = this.settings;
                const msg = {
                    id: it.id, token, file: f, thumb: wantThumb,
                    opts: { format: s.format, quality: s.quality, maxDim: s.maxDim, targetKB: s.targetOn ? s.targetKB : 0, bg: s.bg },
                };
                it._tok = token;
                const r = await runJob(msg);
                const cur = this.items.find((x) => x.id === it.id);
                if (!cur) return;                                  // removed meanwhile
                if (cur._tok !== r.token) return;                  // stale result — a newer job for this item is pending
                if (!r.ok) {
                    cur.status = 'error';
                    cur.error = /unsupported:/.test(r.error) ? 'Your browser cannot encode this format. Pick another.' : (r.error || 'Could not process this image.');
                    return;
                }
                if (cur.outUrl) URL.revokeObjectURL(cur.outUrl);
                let blob = r.blob, kept = false;
                const sameType = blob.type === (f.type || '') ;
                // Never make a file bigger: keep the original if re-encoding in the same format did not help.
                if (sameType && !r.resized && blob.size >= f.size) { blob = f; kept = true; }
                OUTS.set(cur.id, blob);
                cur.outUrl = URL.createObjectURL(blob);
                if (r.thumb && !cur.thumb) cur.thumb = URL.createObjectURL(r.thumb);
                cur.outSize = blob.size; cur.width = r.width; cur.height = r.height; cur.origW = r.origWidth; cur.origH = r.origHeight;
                cur.outFmt = r.format; cur.kept = kept; cur.ms = r.ms;
                cur.outName = baseName(cur.name) + '.' + (kept ? (cur.name.split('.').pop().toLowerCase()) : EXT[r.format]);
                cur.status = 'done';
            },

            onSettingsChanged() {
                this.preset = '';
                clearTimeout(this._t);
                this._t = setTimeout(() => {
                    for (const it of this.items) if (it.status !== 'error' || FILES.has(it.id)) it.status = 'queued';
                    this.processAll(true);
                }, 280);
            },

            applyPreset(p) {
                this.preset = p;
                const map = { balanced: 78, small: 55, quality: 92 };
                this.settings.quality = map[p];
                if (p === 'small' && !this.settings.maxDim) this.settings.maxDim = 0;
                clearTimeout(this._t);
                this._t = setTimeout(() => { for (const it of this.items) it.status = 'queued'; this.processAll(true); }, 120);
            },

            setFormat(f) {
                if (f !== 'auto' && this.support[f] === false) return;
                this.settings.format = f;
                const keep = this.preset; this.onSettingsChanged(); this.preset = keep;
            },

            /* ---------- actions ---------- */
            saved(it) { return it.origSize ? Math.round((1 - it.outSize / it.origSize) * 100) : 0; },
            dl(it) { const b = OUTS.get(it.id); if (b) download(b, it.outName); },
            remove(it) {
                if (it.outUrl) URL.revokeObjectURL(it.outUrl);
                if (it.thumb) URL.revokeObjectURL(it.thumb);
                if (it.origUrl) URL.revokeObjectURL(it.origUrl);
                FILES.delete(it.id); OUTS.delete(it.id);
                this.items = this.items.filter((x) => x.id !== it.id);
                if (this.compareId === it.id) this.compareId = null;
            },
            clearAll() { [...this.items].forEach((i) => this.remove(i)); this.notice = ''; },
            retry(it) { this.run(it, ++this._token, !it.thumb); },

            openCompare(it) {
                if (!it.origUrl) it.origUrl = URL.createObjectURL(FILES.get(it.id));
                this.sliderPos = 50; this.compareId = it.id;
            },
            closeCompare() { const it = this.compareItem; this.compareId = null; if (it && it.origUrl) { URL.revokeObjectURL(it.origUrl); it.origUrl = ''; } },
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
                    const seen = new Map();
                    const entries = list.map((it) => {
                        let n = it.outName; const c = seen.get(n) || 0; seen.set(n, c + 1);
                        if (c) n = baseName(n) + ` (${c})` + n.slice(n.lastIndexOf('.'));
                        return { name: n, blob: OUTS.get(it.id) };
                    });
                    const zip = await makeZip(entries);
                    const d = new Date(), p = (x) => String(x).padStart(2, '0');
                    download(zip, `compressly-${d.getFullYear()}${p(d.getMonth() + 1)}${p(d.getDate())}-${p(d.getHours())}${p(d.getMinutes())}.zip`);
                } finally { this.zipping = false; }
            },
        };
    };
})();
