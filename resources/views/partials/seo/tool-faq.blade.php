@php($t = config('seo_tools.' . $tool))
<h2>Frequently asked questions</h2>
@foreach($t['faqs'] as $f)
    <h3 class="cp-faq-q">{{ $f[0] }}</h3>
    <p>{{ $f[1] }}</p>
@endforeach
