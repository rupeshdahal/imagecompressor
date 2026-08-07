@extends('layouts.page')

@section('title', 'WebP Compressor — Compress WebP Images Online Free | CompresslyPro')
@section('description', 'Free online WebP image compressor. Reduce WebP file sizes up to 90% smaller for superfast loading websites. Free, instant download, no registration.')
@section('keywords', 'webp compressor, compress webp online, reduce webp size, webp image optimizer, webp size reducer, shrink webp image, webp compressor online free')
@section('canonical', route('tool.compress.webp'))
@section('og_type', 'website')
@section('og_title', 'WebP Compressor — Compress WebP Images Online Free')
@section('og_description', 'Compress WebP images up to 90% smaller online for free. Boost your web page speed and Core Web Vitals.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('tool.compress') }}" class="hover:text-brand-600 transition-colors font-medium">Compressor</a>
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">WebP Compressor</span>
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
            "name": "CompresslyPro WebP Compressor",
            "description": "Free online WebP compressor that shrinks modern WebP image files for faster website loading.",
            "image": "https://compresslypro.com/og-image.png",
            "url": "https://compresslypro.com/compress-webp",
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
                    "name": "Why should I compress WebP images?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Compressing WebP images reduces page load time, saves server bandwidth, and improves Google Core Web Vitals (LCP scores)."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Does WebP compression reduce visual quality?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "CompresslyPro optimizes WebP files using advanced lossy and lossless algorithms that maintain visual crispness while eliminating redundant data."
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
            ⚡ Modern Web Format Optimizer
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Compress WebP Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Compress modern WebP graphics <strong class="text-gray-700">up to 90% smaller</strong>. Boost website speed, lower bandwidth usage, and improve Google Core Web Vitals.
        </p>
    </div>

    {{-- CTA Card --}}
    <div class="bg-white rounded-3xl border-2 border-dashed border-brand-300 p-10 text-center mb-14 hover:border-brand-500 hover:shadow-lg transition-all">
        <div class="mx-auto w-20 h-20 bg-gradient-to-br from-brand-500 to-brand-700 rounded-3xl flex items-center justify-center mb-5 shadow-xl shadow-brand-500/25">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
        </div>
        <h2 class="text-xl font-bold mb-2">Compress WebP Image Now</h2>
        <p class="text-gray-500 mb-6 max-w-md mx-auto">Upload WebP files up to 20 MB for rapid compression and instant download.</p>
        <a href="/#compress" class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 text-white font-bold px-8 py-3.5 rounded-2xl shadow-lg shadow-brand-500/25 hover:shadow-xl hover:from-brand-500 hover:to-brand-600 transition-all text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Open WebP Compressor
        </a>
    </div>

    {{-- Content --}}
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10 prose max-w-none">
        <h2>Why Use WebP Compression?</h2>
        <p>WebP developed by Google provides superior lossy and lossless compression for images on the web. Further compressing WebP files removes redundant internal data and optimizes palette quality for ultra-fast LCP (Largest Contentful Paint) benchmarks.</p>
    </div>

    {{-- Related Tools & Guides --}}
    <div class="bg-gradient-to-br from-gray-900 to-indigo-950 rounded-3xl p-8 sm:p-10 text-white shadow-xl">
        <h3 class="text-xl font-bold mb-4">Related Tools &amp; Compression Guides</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <a href="{{ route('tool.compress.jpg') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">JPG Compressor &rarr;</a>
            <a href="{{ route('tool.convert') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image Format Converter &rarr;</a>
            <a href="{{ route('tool.resize') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image Resizer &rarr;</a>
            <a href="/blog/webp-vs-jpg-vs-png" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">WebP vs JPG vs PNG Guide &rarr;</a>
            <a href="/blog/core-web-vitals-image-optimization" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Core Web Vitals Guide &rarr;</a>
            <a href="/blog/how-to-compress-images-for-web" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Web Image Optimization &rarr;</a>
        </div>
    </div>

</div>
@endsection
