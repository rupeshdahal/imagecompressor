/* CompresslyPro shared browser utilities (no network, no dependencies). */
(function () {
    'use strict';

    const CRC = (() => {
        const t = new Uint32Array(256);
        for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; }
        return t;
    })();

    function crc32(buf) { let c = 0xFFFFFFFF; for (let i = 0; i < buf.length; i++) c = CRC[(c ^ buf[i]) & 0xFF] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }

    /** Minimal STORE-only ZIP writer. entries: [{name, blob}] */
    async function makeZip(entries) {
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
        let csize = 0; for (const c of central) csize += c.byteLength;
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

    function baseName(n) { return String(n).replace(/\.[^.]+$/, '') || 'file'; }

    function stamp() {
        const d = new Date(), p = (x) => String(x).padStart(2, '0');
        return `${d.getFullYear()}${p(d.getMonth() + 1)}${p(d.getDate())}-${p(d.getHours())}${p(d.getMinutes())}`;
    }

    /** Add " (n)" to duplicate names so a ZIP never has clashing entries. */
    function uniqueNames(list) {
        const seen = new Map();
        return list.map((n) => {
            const c = seen.get(n) || 0; seen.set(n, c + 1);
            if (!c) return n;
            const i = n.lastIndexOf('.');
            return i < 0 ? `${n} (${c})` : `${n.slice(0, i)} (${c})${n.slice(i)}`;
        });
    }

    /**
     * Anonymous usage stats: numbers only (action, formats, sizes, quality, dimensions).
     * Never sends file names, file contents or image data. Respects Do Not Track / GPC.
     */
    function track(events) {
        try {
            if (!events || !events.length) return;
            if (navigator.doNotTrack === '1' || navigator.globalPrivacyControl) return;
            const token = document.querySelector('meta[name="csrf-token"]');
            const batch = events.length > 1 && crypto.randomUUID ? crypto.randomUUID() : null;
            fetch('/stats/event', {
                method: 'POST', keepalive: true, credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token ? token.content : '' },
                body: JSON.stringify({ events: events.slice(0, 100), batch_id: batch, page: location.pathname }),
            }).catch(() => {});
        } catch (_) { /* analytics must never break the tool */ }
    }

    window.CP = { track, crc32, makeZip, fmtBytes, download, baseName, stamp, uniqueNames };
})();
