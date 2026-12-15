/* Alpine components: watermark, URL compress, image<->PDF. Needs tools-core.js and window.__cp. */
/* ─── Watermark Tool ─────────────────────────────────────────── */
function watermarkTool() {
    return {
        wstate: 'idle',
        wfile: null,
        wfileName: '',
        wtext: '',
        wposition: 'bottom-right',
        wopacity: 70,
        wfontSize: 36,
        wfontFamily: 'arial',
        wcolor: '#ffffff',
        wrotation: 0,
        wmode: 'single',
        wtileSpacing: 150,
        wresult: {},
        werrorMessage: '',
        wuploadProgress: 0,
        wpositions: [
            { value: 'top-left',      label: '↖ Top Left' },
            { value: 'top-center',    label: '↑ Top Center' },
            { value: 'top-right',     label: '↗ Top Right' },
            { value: 'middle-left',   label: '← Mid Left' },
            { value: 'center',        label: '⊙ Center' },
            { value: 'middle-right',  label: '→ Mid Right' },
            { value: 'bottom-left',   label: '↙ Bot Left' },
            { value: 'bottom-center', label: '↓ Bot Center' },
            { value: 'bottom-right',  label: '↘ Bot Right' },
        ],
        wrotations: [
            { value: 0,   label: '0°' },
            { value: -30, label: '-30°' },
            { value: -45, label: '-45°' },
            { value: -60, label: '-60°' },
        ],
        initWatermark() {},
        wHandleFile(e) {
            const file = (e.target.files || [])[0];
            if (!file) return;
            const ok = ['image/jpeg','image/png','image/webp'];
            if (!ok.includes(file.type)) { this.werrorMessage = 'Only JPG/PNG/WebP supported.'; return; }
            if (file.size > 20 * 1024 * 1024) { this.werrorMessage = 'Max 20MB.'; return; }
            this.werrorMessage = ''; this.wfile = file; this.wfileName = file.name;
            this.wstate = 'settings';
            e.target.value = '';
        },
        async wApply() {
            if (!this.wfile || !this.wtext.trim()) return;
            this.wstate = 'processing';
            this.wuploadProgress = 0;
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            // Strip # from color hex for backend
            const colorHex = this.wcolor.replace('#', '');
            try {
                let data;
                if (this.wfile.size <= 2 * 1024 * 1024) {
                    const fd = new FormData();
                    fd.append('image', this.wfile);
                    fd.append('text', this.wtext);
                    fd.append('position', this.wposition);
                    fd.append('opacity', this.wopacity);
                    fd.append('size', this.wfontSize);
                    fd.append('color', this.wcolor);
                    fd.append('font_family', this.wfontFamily);
                    fd.append('rotation', this.wrotation);
                    fd.append('wm_mode', this.wmode);
                    fd.append('tile_spacing', this.wtileSpacing);
                    const res = await fetch(window.__cp.wmk, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Watermark failed.');
                } else {
                    const { uploadId, totalChunks } = await uploadInChunks(
                        this.wfile,
                        p => { this.wuploadProgress = p; },
                        window.__cp.t2seg
                    );
                    this.wuploadProgress = 85;
                    const fd = new FormData();
                    fd.append('upload_id', uploadId);
                    fd.append('total_chunks', totalChunks);
                    fd.append('original_name', this.wfile.name);
                    fd.append('action', 'watermark');
                    fd.append('text', this.wtext);
                    fd.append('position', this.wposition);
                    fd.append('opacity', this.wopacity);
                    fd.append('size', this.wfontSize);
                    fd.append('color', this.wcolor);
                    fd.append('font_family', this.wfontFamily);
                    fd.append('rotation', this.wrotation);
                    fd.append('wm_mode', this.wmode);
                    fd.append('tile_spacing', this.wtileSpacing);
                    const res = await fetch(window.__cp.t2don, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Watermark failed.');
                    this.wuploadProgress = 100;
                }
                this.wresult = data; this.wstate = 'result';
            } catch (err) {
                this.werrorMessage = err.message || 'Error applying watermark.';
                this.wstate = 'settings';
            }
        },
        wReset() {
            this.wstate = 'idle'; this.wfile = null; this.wfileName = '';
            this.wtext = ''; this.wresult = {}; this.werrorMessage = ''; this.wuploadProgress = 0;
        },
    };
}

/* ─── URL Compressor ─────────────────────────────────────────── */
function urlCompressor() {
    return {
        ustate: 'idle',
        uurl: '',
        uquality: 50,
        uresult: {},
        uerrorMessage: '',
        async uCompress() {
            if (!this.uurl.trim()) return;
            this.ustate = 'processing';
            this.uerrorMessage = '';
            const fd = new FormData();
            fd.append('url', this.uurl);
            fd.append('quality', this.uquality);
            try {
                const res = await fetch(window.__cp.urlp, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'URL compression failed.');
                this.uresult = data; this.ustate = 'result';
            } catch (err) {
                this.uerrorMessage = err.message || 'An error occurred.';
                this.ustate = 'error';
            }
        },
        uReset() {
            this.ustate = 'idle'; this.uurl = ''; this.uresult = {}; this.uerrorMessage = '';
        },
    };
}

/* ─── Image → PDF Tool ───────────────────────────────────────── */
function imgToPdfTool() {
    return {
        pstate: 'idle',
        pfile: null,
        pfileName: '',
        ppageSize: 'A4',
        porientation: 'portrait',
        presult: {},
        perrorMessage: '',
        puploadProgress: 0,
        pHandleFile(e) {
            const file = (e.target.files || [])[0];
            if (!file) return;
            const ok = ['image/jpeg','image/png','image/webp'];
            if (!ok.includes(file.type)) { this.perrorMessage = 'Only JPG/PNG/WebP supported.'; return; }
            if (file.size > 20 * 1024 * 1024) { this.perrorMessage = 'Max 20MB.'; return; }
            this.perrorMessage = ''; this.pfile = file; this.pfileName = file.name;
            this.pstate = 'settings';
            e.target.value = '';
        },
        async pConvert() {
            if (!this.pfile) return;
            this.pstate = 'processing';
            this.puploadProgress = 0;
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            try {
                let data;
                if (this.pfile.size <= 2 * 1024 * 1024) {
                    // Small file: direct POST
                    const fd = new FormData();
                    fd.append('image', this.pfile);
                    fd.append('page_size', this.ppageSize);
                    fd.append('orientation', this.porientation);
                    const res = await fetch(window.__cp.i2p, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'PDF conversion failed.');
                } else {
                    // Large file: chunked upload then finalize
                    const { uploadId, totalChunks } = await uploadInChunks(
                        this.pfile,
                        p => { this.puploadProgress = p; },
                        window.__cp.t2seg
                    );
                    this.puploadProgress = 85;
                    const fd = new FormData();
                    fd.append('upload_id', uploadId);
                    fd.append('total_chunks', totalChunks);
                    fd.append('original_name', this.pfile.name);
                    fd.append('action', 'img_to_pdf');
                    fd.append('page_size', this.ppageSize);
                    fd.append('orientation', this.porientation);
                    const res = await fetch(window.__cp.t2don, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'PDF conversion failed.');
                    this.puploadProgress = 100;
                }
                this.presult = data; this.pstate = 'result';
            } catch (err) {
                this.perrorMessage = err.message || 'An error occurred.';
                this.pstate = 'error';
            }
        },
        pReset() {
            this.pstate = 'idle'; this.pfile = null; this.pfileName = '';
            this.presult = {}; this.perrorMessage = ''; this.puploadProgress = 0;
        },
    };
}

/* ─── PDF → Image Tool ───────────────────────────────────────── */
function pdfToImgTool() {
    return {
        pdfistate: 'idle',
        pdfifile: null,
        pdfifileName: '',
        pdfiformat: 'jpg',
        pdfidpi: 150,
        pdfiresult: {},
        pdfierrorMessage: '',
        pdfiuploadProgress: 0,
        pdfiHandleFile(e) {
            const file = (e.target.files || [])[0];
            if (!file) return;
            if (file.type !== 'application/pdf') { this.pdfierrorMessage = 'Only PDF files supported.'; return; }
            if (file.size > 20 * 1024 * 1024) { this.pdfierrorMessage = 'Max 20MB.'; return; }
            this.pdfierrorMessage = ''; this.pdfifile = file; this.pdfifileName = file.name;
            this.pdfistate = 'settings';
            e.target.value = '';
        },
        async pdfiConvert() {
            if (!this.pdfifile) return;
            this.pdfistate = 'processing';
            this.pdfiuploadProgress = 0;
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            try {
                let data;
                if (this.pdfifile.size <= 2 * 1024 * 1024) {
                    // Small file: direct POST
                    const fd = new FormData();
                    fd.append('pdf', this.pdfifile);
                    fd.append('format', this.pdfiformat);
                    fd.append('dpi', this.pdfidpi);
                    const res = await fetch(window.__cp.p2i, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Conversion failed.');
                } else {
                    // Large file: chunked upload then finalize
                    const { uploadId, totalChunks } = await uploadInChunks(
                        this.pdfifile,
                        p => { this.pdfiuploadProgress = p; },
                        window.__cp.t2seg
                    );
                    this.pdfiuploadProgress = 85;
                    const fd = new FormData();
                    fd.append('upload_id', uploadId);
                    fd.append('total_chunks', totalChunks);
                    fd.append('original_name', this.pdfifile.name);
                    fd.append('action', 'pdf_to_img');
                    fd.append('format', this.pdfiformat);
                    fd.append('dpi', this.pdfidpi);
                    const res = await fetch(window.__cp.t2don, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrf },
                        body: fd,
                    });
                    data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Conversion failed.');
                    this.pdfiuploadProgress = 100;
                }
                this.pdfiresult = data; this.pdfistate = 'result';
            } catch (err) {
                this.pdfierrorMessage = err.message || 'An error occurred.';
                this.pdfistate = 'error';
            }
        },
        pdfiReset() {
            this.pdfistate = 'idle'; this.pdfifile = null; this.pdfifileName = '';
            this.pdfiresult = {}; this.pdfierrorMessage = ''; this.pdfiuploadProgress = 0;
        },
    };
}
