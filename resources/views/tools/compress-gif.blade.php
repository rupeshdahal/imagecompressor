@extends('layouts.page')

@section('title', 'GIF Compressor — Compress GIF Images & Animations Online Free | CompresslyPro')
@section('description', 'Free online GIF image compressor. Reduce GIF file sizes up to 80% smaller while maintaining animation flow. No signup, free instant download.')
@section('keywords', 'gif compressor, compress gif online, reduce gif size, animated gif compressor, shrink gif file, gif optimizer online free')
@section('canonical', route('tool.compress.gif'))
@section('og_type', 'website')
@section('og_title', 'GIF Compressor — Compress Animated GIF Images Online Free')
@section('og_description', 'Compress GIF images online free. Reduce heavy GIF animation file sizes without losing animation smoothness.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('tool.compress') }}" class="hover:text-brand-600 transition-colors font-medium">Compressor</a>
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">GIF Compressor</span>
        <meta itemprop="position" content="3">
    </li>
@endsection

@section('head')
@verbatim
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "SoftwareApplication",
            "name": "CompresslyPro GIF Compressor",
            "description": "Free online GIF compressor that reduces static and animated GIF file sizes.",
            "image": "https://compresslypro.com/og-image.png",
            "url": "https://compresslypro.com/compress-gif",
            "applicationCategory": "MultimediaApplication",
            "operatingSystem": "All",
            "isAccessibleForFree": true,
            "offers": {
                "@type": "Offer",
                "price": "0",
                "priceCurrency": "USD",
                "availability": "https://schema.org/InStock"
            }
        },
        {
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How do I reduce GIF file size online?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Upload your GIF file to CompresslyPro GIF Compressor, choose your preferred compression level, and click Download."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Does GIF compression preserve animation?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes, CompresslyPro preserves animation frame sequences while optimizing color palettes and reducing file weight."
                    }
                }
            ]
        }
    ]
}
</script>
@endverbatim
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Hero --}}
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-brand-50 text-brand-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            🎞️ GIF & Animation Compressor
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Compress GIF Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Reduce heavy GIF animation file sizes <strong class="text-gray-700">up to 80% smaller</strong>. Perfect for social media, chat apps, and fast website embeds.
        </p>
    </div>

    {{-- CTA Card --}}
    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'export'])
    </div>

    {{-- Content --}}
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10 prose max-w-none">
        <h2>How GIF Compression Works</h2>
        <p>GIF animations often contain large amounts of redundant color data across frames. By re-encoding color tables and optimizing frame diffs, GIF file size can be reduced dramatically while retaining full animation flow.</p>
    </div>

    {{-- Related Tools & Guides --}}
    <div class="bg-gradient-to-br from-gray-900 to-indigo-950 rounded-3xl p-8 sm:p-10 text-white shadow-xl">
        <h3 class="text-xl font-bold mb-4">Related Tools &amp; Compression Guides</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <a href="{{ route('tool.compress.jpg') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">JPG Compressor &rarr;</a>
            <a href="{{ route('tool.compress.webp') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">WebP Compressor &rarr;</a>
            <a href="{{ route('tool.convert') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image Format Converter &rarr;</a>
            <a href="/blog/best-image-formats-for-social-media" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Social Media Image Formats &rarr;</a>
            <a href="/blog/webp-vs-jpg-vs-png" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">WebP vs JPG vs PNG Guide &rarr;</a>
            <a href="/blog/how-to-compress-images-for-web" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Web Image Optimization &rarr;</a>
        </div>
    </div>

</div>
@include('partials.studio-runtime')
@endsection
