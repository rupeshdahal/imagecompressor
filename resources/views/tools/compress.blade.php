@extends('layouts.page')

@section('title', 'Image Compressor — Compress Image Online Free, Reduce JPG PNG WebP Size | CompresslyPro')
@section('description', 'Free image compressor online. Compress JPG, PNG, WebP and GIF files up to 90% smaller — reduce image size without losing quality. No signup, no watermarks, instant download.')
@section('keywords', 'image compressor, compress image online free, reduce image size, compress jpg online, compress png online, compress webp, reduce photo size, compress image without losing quality, image size reducer, online image optimizer, compress image to 100kb, compress image to 200kb, compress image for website, compress image for email, image file size reducer, photo compressor online')
@section('canonical', route('tool.compress'))
@section('og_type', 'website')
@section('og_title', 'Image Compressor — Compress JPG PNG WebP Online Free, No Signup')
@section('og_description', 'Compress JPG, PNG, WebP images up to 90% smaller online for free. Reduce image size without losing quality. Adjustable quality slider + before/after comparison.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Image Compressor</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'compress'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    {{-- Hero --}}
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-brand-50 to-indigo-100 text-brand-700 text-xs sm:text-sm font-bold px-4 py-1.5 rounded-full mb-4 shadow-sm border border-brand-200/50">
            🗜️ Free · No Signup · Unlimited Usage
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Compress Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Reduce JPG, PNG, WebP and GIF file sizes <strong class="text-gray-700">up to 90% smaller</strong> without visible quality loss. Adjustable quality slider with real-time before/after comparison.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'compress'])

    {{-- CTA Card --}}
    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'export'])
    </div>

    {{-- SEO Content --}}
    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10">
        <div class="prose max-w-none">
            @include('partials.seo.tool-steps', ['tool' => 'compress'])

            <h2>Why Compress Images?</h2>
            <p>Image compression is essential for web performance, email attachments, and storage efficiency:</p>
            <ul>
                <li><strong>Faster websites.</strong> Images account for 42% of the average web page's weight. Compressing them improves load times, Core Web Vitals scores, and Google search rankings.</li>
                <li><strong>Smaller email attachments.</strong> Most email providers limit attachments to 20–25 MB. Compressing photos from 3–5 MB to under 500 KB means you can attach many more images.</li>
                <li><strong>Save storage space.</strong> Whether you're storing images on your phone, cloud drive, or server, compressed images use significantly less space.</li>
                <li><strong>Better user experience.</strong> Faster-loading images mean visitors see your content sooner and are less likely to leave your site.</li>
            </ul>

            <h2>Supported Image Formats</h2>
            <table>
                <thead>
                    <tr><th>Format</th><th>Input</th><th>Typical Reduction</th></tr>
                </thead>
                <tbody>
                    <tr><td>JPEG / JPG</td><td>✅ Supported</td><td>50–80%</td></tr>
                    <tr><td>PNG</td><td>✅ Supported</td><td>40–70%</td></tr>
                    <tr><td>WebP</td><td>✅ Supported</td><td>30–60%</td></tr>
                    <tr><td>GIF</td><td>✅ Supported</td><td>20–50%</td></tr>
                </tbody>
            </table>

            <h2>Quality Settings Guide</h2>
            <p>Choosing the right compression quality depends on your use case:</p>
            <ul>
                <li><strong>80–90%:</strong> Archival quality. Minimal compression but nearly lossless results. Best for print or professional photography.</li>
                <li><strong>60–70%:</strong> Web hero images. Excellent quality with significant file size reduction. Ideal for above-the-fold content.</li>
                <li><strong>40–50%:</strong> General web use. The sweet spot for most images — 60–80% smaller with imperceptible quality loss.</li>
                <li><strong>20–30%:</strong> Maximum compression. Visible artifacts may appear but file sizes are extremely small. Useful for thumbnails or low-bandwidth scenarios.</li>
            </ul>

            @include('partials.seo.tool-faq', ['tool' => 'compress'])
        </div>
    </div>

    {{-- Related Tools --}}
    <div class="mb-10">
        <h2 class="text-2xl font-extrabold mb-6">Related Tools</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <a href="{{ route('tool.batch') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">📦</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Batch Compressor</h3>
                <p class="text-xs text-gray-500">Compress up to 100 images at once</p>
            </a>
            <a href="{{ route('tool.convert') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🔄</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Converter</h3>
                <p class="text-xs text-gray-500">Convert between JPG, PNG, WebP</p>
            </a>
            <a href="{{ route('tool.resize') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">↔️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Resizer</h3>
                <p class="text-xs text-gray-500">Resize by pixels or percentage</p>
            </a>
        </div>
    </div>

    {{-- Related Blog --}}
    <div>
        <h2 class="text-2xl font-extrabold mb-6">Learn More</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <a href="/blog/how-to-compress-images-for-web" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group">
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Complete Guide to Image Compression for the Web</h3>
                <p class="text-xs text-gray-500">Step-by-step guide covering formats, quality settings, and Core Web Vitals.</p>
            </a>
            <a href="/blog/reduce-image-size-for-email" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group">
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">How to Reduce Image Size for Email</h3>
                <p class="text-xs text-gray-500">Size limits, compression settings, and newsletter best practices.</p>
            </a>
        </div>
    </div>
</div>
@include('partials.studio-runtime')
@endsection
