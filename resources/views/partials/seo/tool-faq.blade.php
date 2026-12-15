@php($t = config('seo_tools.' . $tool))
<h2>Frequently asked questions</h2>
@foreach($t['faqs'] as $f)
    <h3 class="cp-faq-q">{{ $f[0] }}</h3>
    <p>{{ $f[1] }}</p>
@endforeach

@php($guides = collect(config('seo_guides'))->filter(fn ($g) => in_array($tool, $g['tools'] ?? [], true)))
@if($guides->isNotEmpty())
    <h2>Guides</h2>
    <ul>
        @foreach($guides as $slug => $g)
            <li><a href="/blog/{{ $slug }}">{{ $g['h1'] }}</a></li>
        @endforeach
    </ul>
@endif
