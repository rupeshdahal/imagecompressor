@extends('layouts.page')

@section('title', 'JPG Compressor — Compress JPG Images Online Free, Reduce JPEG Size | CompresslyPro')
@section('description', 'Free online JPG & JPEG image compressor. Compress JPG photos up to 90% smaller without visible quality loss. Fast, free, no signup, privacy-first.')
@section('keywords', 'jpg compressor, compress jpg online, reduce jpeg size, compress jpeg image, jpg size reducer, shrink jpg photo, compress jpg to 100kb, compress jpg to 200kb, online jpg optimizer')
@section('canonical', route('tool.compress.jpg'))
@section('og_type', 'website')
@section('og_title', 'JPG Compressor — Compress JPG & JPEG Images Online Free')
@section('og_description', 'Compress JPG and JPEG photos up to 90% smaller online for free. Adjustable quality control with real-time before/after comparison.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('tool.compress') }}" class="hover:text-brand-600 transition-colors font-medium">Compressor</a>
    </li>
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">JPG Compressor</span>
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
            "name": "CompresslyPro JPG Compressor",
            "description": "Free online JPG and JPEG compressor that reduces photo file sizes by up to 90% without visible quality loss.",
            "image": "https://compresslypro.com/og-image.png",
            "url": "https://compresslypro.com/compress-jpg",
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
            "@type": "HowTo",
            "name": "How to Compress JPG Images Online",
            "description": "Compress JPG and JPEG files online for free in three easy steps.",
            "totalTime": "PT1M",
            "step": [
                {
                    "@type": "HowToStep",
                    "position": 1,
                    "name": "Upload JPG photo",
                    "text": "Drag and drop your JPG or JPEG image file into the compressor."
                },
                {
                    "@type": "HowToStep",
                    "position": 2,
                    "name": "Adjust quality slider",
                    "text": "Choose your desired compression quality level from 10% to 90%."
                },
                {
                    "@type": "HowToStep",
                    "position": 3,
                    "name": "Download compressed JPG",
                    "text": "Preview the compressed image and click Download to save."
                }
            ]
        },
        {
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How do I compress a JPG file online for free?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Upload your JPG or JPEG image to CompresslyPro JPG Compressor, adjust the quality slider to your preferred setting (50-60% recommended), and click Download."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can I compress a JPG image to 100KB or 200KB?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes, adjusting the quality slider allows you to reduce JPG file size to under 100KB or 200KB depending on initial image dimensions."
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
            📷 Dedicated JPG & JPEG Optimizer
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Compress JPG Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Shrink JPG and JPEG file sizes <strong class="text-gray-700">up to 90% smaller</strong> while preserving visual crispness. Ideal for web pages, email attachments, and online stores.
        </p>
    </div>

    {{-- Call to Action Card --}}
    <div class="bg-white rounded-3xl border-2 border-dashed border-brand-300 p-10 text-center mb-14 hover:border-brand-500 hover:shadow-lg transition-all">
        <div class="mx-auto w-20 h-20 bg-gradient-to-br from-brand-500 to-brand-700 rounded-3xl flex items-center justify-center mb-5 shadow-xl shadow-brand-500/25">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
        </div>
        <h2 class="text-xl font-bold mb-2">Compress Your JPG Photo Now</h2>
        <p class="text-gray-500 mb-6 max-w-md mx-auto">Upload any .jpg or .jpeg photo up to 20 MB for instant server-side lossy compression.</p>
        <a href="/#compress" class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-600 to-brand-700 text-white font-bold px-8 py-3.5 rounded-2xl shadow-lg shadow-brand-500/25 hover:shadow-xl hover:from-brand-500 hover:to-brand-600 transition-all text-base">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Open JPG Compressor
        </a>
    </div>

    {{-- SEO Articles --}}
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10 prose max-w-none">
        <h2>Why JPG Compression Matters</h2>
        <p>JPEG (JPG) is the standard format for digital photography and web graphics. Because JPEG uses lossy discrete cosine transform compression, optimizing quality parameters significantly decreases file weight without noticeable visual degradation.</p>
        
        <h2>Recommended JPG Quality Levels</h2>
        <ul>
            <li><strong>75–85%:</strong> High quality for photography portfolios and product images.</li>
            <li><strong>50–60%:</strong> Standard web optimization. Achieves 60–80% size reduction.</li>
            <li><strong>30–45%:</strong> High compression for email newsletters and rapid mobile loading.</li>
        </ul>
    </div>

    {{-- Related Tools & Guides --}}
    <div class="bg-gradient-to-br from-gray-900 to-indigo-950 rounded-3xl p-8 sm:p-10 text-white shadow-xl">
        <h3 class="text-xl font-bold mb-4">Related Tools &amp; Compression Guides</h3>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 text-sm">
            <a href="{{ route('tool.compress.webp') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">WebP Compressor &rarr;</a>
            <a href="{{ route('tool.convert') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image Format Converter &rarr;</a>
            <a href="{{ route('tool.resize') }}" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image Resizer &rarr;</a>
            <a href="/blog/webp-vs-jpg-vs-png" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">WebP vs JPG vs PNG Guide &rarr;</a>
            <a href="/blog/how-to-compress-images-for-web" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Web Image Optimization Guide &rarr;</a>
            <a href="/blog/image-seo-best-practices" class="p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all font-semibold">Image SEO Best Practices &rarr;</a>
        </div>
    </div>

</div>
@endsection
