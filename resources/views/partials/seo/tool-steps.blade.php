@php($t = config('seo_tools.' . $tool))
<h2>How to use the {{ $t['name'] }}</h2>
<ol>
    @foreach($t['steps'] as $s)
        <li><strong>{{ $s[0] }}.</strong> {{ $s[1] }}</li>
    @endforeach
</ol>

<h2>Privacy: your files stay on your device</h2>
<p>{{ $t['name'] }} runs entirely in your browser. Your files are never uploaded to CompresslyPro or any other server, which makes it safe for private photos, IDs, contracts and client work. We only receive anonymous usage numbers (tool used, formats, file sizes) after a download, never file names or contents.</p>
