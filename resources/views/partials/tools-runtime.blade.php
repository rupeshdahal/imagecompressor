    {{-- API endpoint config (base64-encoded to avoid plain-text scraping) --}}
    <script>
        (function(){
            var _e = atob;
            window.__cp = {
                seg:  _e('{{ base64_encode(route("upload.chunk")) }}'),
                done: _e('{{ base64_encode(route("upload.finalize")) }}'),
                proc: _e('{{ base64_encode(route("image.compress")) }}'),
                xfm:  _e('{{ base64_encode(route("image.convert")) }}'),
                btch: _e('{{ base64_encode(route("batch.compress")) }}'),
                bzip: _e('{{ base64_encode(route("batch.zip")) }}'),
                btchf: _e('{{ base64_encode(route("batch.finalize")) }}'),
                rsz:  _e('{{ base64_encode(route("image.resize")) }}'),
                urlp: _e('{{ base64_encode(route("url.compress")) }}'),
                i2p:  _e('{{ base64_encode(route("image.to.pdf")) }}'),
                p2i:  _e('{{ base64_encode(route("pdf.to.image")) }}'),
                wmk:  _e('{{ base64_encode(route("image.watermark")) }}'),
                t2seg: _e('{{ base64_encode(route("t2.chunk")) }}'),
                t2don: _e('{{ base64_encode(route("t2.finalize")) }}'),
            };
        })();
    </script>

<script src="{{ asset('js/tools-core.js') }}?v={{ @filemtime(public_path('js/tools-core.js')) }}"></script>
<script src="{{ asset('js/tools-more.js') }}?v={{ @filemtime(public_path('js/tools-more.js')) }}"></script>
