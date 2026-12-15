{{-- Client-side tool runtime. $pdf = true also loads the PDF tools. --}}
<script src="{{ asset('js/cp-utils.js') }}?v={{ @filemtime(public_path('js/cp-utils.js')) }}"></script>
@if(!empty($pdf))
<script src="{{ asset('js/pdf-tools.js') }}?v={{ @filemtime(public_path('js/pdf-tools.js')) }}"></script>
@else
<script src="{{ asset('js/studio.js') }}?v={{ @filemtime(public_path('js/studio.js')) }}"></script>
@endif
