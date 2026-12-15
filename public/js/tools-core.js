/* Shared helpers for CompresslyPro server-side tools. */
/* ─── Shared chunked uploader ────────────────────────────────── */
const CHUNK_SIZE = 1 * 1024 * 1024; // 1 MB per chunk

async function uploadInChunks(file, onProgress, chunkEndpoint) {
    const endpoint    = chunkEndpoint || window.__cp.seg;
    const totalChunks = Math.ceil(file.size / CHUNK_SIZE);
    const uploadId    = crypto.randomUUID ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2);
    const csrf        = document.querySelector('meta[name="csrf-token"]').content;

    for (let i = 0; i < totalChunks; i++) {
        const start = i * CHUNK_SIZE;
        const end   = Math.min(start + CHUNK_SIZE, file.size);
        const chunk = file.slice(start, end);

        const fd = new FormData();
        fd.append('chunk',        chunk, file.name);
        fd.append('upload_id',    uploadId);
        fd.append('chunk_index',  i);
        fd.append('total_chunks', totalChunks);

        const res = await fetch(endpoint, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: fd,
        });
        if (!res.ok) {
            const err = await res.json().catch(() => ({}));
            throw new Error(err.message || `Chunk ${i} upload failed.`);
        }
        // Report progress: chunk upload counts for 80%, finalize for remaining 20%
        onProgress(Math.round(((i + 1) / totalChunks) * 80));
    }
    return { uploadId, totalChunks };
}

/* ─── Shared download helper ─────────────────────────────────── */
async function downloadFromUrl(url, filename) {
    if (!url) return;
    try {
        const res = await fetch(url, { headers: { 'Accept': '*/*' } });
        if (!res.ok) throw new Error('Download failed (' + res.status + ')');
        const blob = await res.blob();
        const objectUrl = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = objectUrl;
        a.download = filename || url.split('/').pop() || 'download';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(objectUrl), 10000);
    } catch (err) {
        console.error('Download error:', err);
        // Fallback: open in new tab
        window.open(url, '_blank');
    }
}
