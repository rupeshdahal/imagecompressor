@extends('layouts.page')

@section('title', 'Image Converter Online Free — Convert JPG to PNG, PNG to WebP, WebP to JPG | CompresslyPro')
@section('description', 'Free online image converter. Convert JPG to PNG, PNG to JPG, WebP to JPG, JPG to WebP instantly. No signup, no file size limits. High-quality image format conversion in seconds.')
@section('keywords', 'image converter online free, jpg to png, png to jpg, webp to jpg, jpg to webp, png to webp, webp to png, convert image format online, convert jpg to png free, convert png to jpg online, image format converter, jpg converter, png converter, webp converter, convert photo online, change image format')
@section('canonical', route('tool.convert'))
@section('og_type', 'website')
@section('og_title', 'Image Converter — Convert JPG PNG WebP Online Free, No Signup')
@section('og_description', 'Convert JPG to PNG, PNG to JPG, WebP to JPG and more online for free. No signup, instant results, high-quality image format conversion.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Image Converter</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'convert'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-purple-50 text-purple-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            🔄 Free · Instant · No Signup
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Convert Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Convert between <strong class="text-gray-700">JPG, PNG, and WebP</strong> formats instantly. High-quality conversion with no file size limits and no registration required.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'convert'])

    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'export','format'=>'webp'])
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10">
        <div class="prose max-w-none">
            @include('partials.seo.tool-steps', ['tool' => 'convert'])

            <h2>Supported Conversions</h2>
            <table>
                <thead><tr><th>From</th><th>To</th><th>Best For</th></tr></thead>
                <tbody>
                    <tr><td>JPG → PNG</td><td>✅</td><td>When you need transparency support or lossless quality</td></tr>
                    <tr><td>JPG → WebP</td><td>✅</td><td>25–35% smaller files for web use — best for performance</td></tr>
                    <tr><td>PNG → JPG</td><td>✅</td><td>Significantly smaller files when transparency isn't needed</td></tr>
                    <tr><td>PNG → WebP</td><td>✅</td><td>Up to 26% smaller than PNG with lossless quality</td></tr>
                    <tr><td>WebP → JPG</td><td>✅</td><td>Broad compatibility with older software and email clients</td></tr>
                    <tr><td>WebP → PNG</td><td>✅</td><td>Lossless format for editing workflows</td></tr>
                </tbody>
            </table>

            <h2>When to Use Each Format</h2>
            <h3>JPG (JPEG)</h3>
            <p>Best for photographs and complex images with smooth colour transitions. Universal compatibility across all browsers, email clients, and devices. Uses lossy compression — smaller files but some quality loss on each save.</p>

            <h3>PNG</h3>
            <p>Best for screenshots, graphics, logos, and any image requiring transparency. Lossless compression preserves every pixel perfectly. Files are larger than JPG or WebP for photographic content.</p>

            <h3>WebP</h3>
            <p>The modern web standard. Supports both lossy and lossless compression, transparency, and animation. 25–35% smaller than JPG and 26% smaller than PNG at equivalent quality. Supported by 97%+ of browsers.</p>

            <h2>Why Convert to WebP?</h2>
            <p>WebP is the optimal format for web images in 2026. Switching from JPG/PNG to WebP typically provides:</p>
            <ul>
                <li><strong>25–35% smaller files</strong> compared to JPEG at equivalent visual quality</li>
                <li><strong>26% smaller files</strong> compared to PNG for lossless images</li>
                <li><strong>Better Core Web Vitals</strong> — smaller images mean faster Largest Contentful Paint (LCP)</li>
                <li><strong>Transparency support</strong> — unlike JPEG, WebP handles alpha channels</li>
            </ul>

            @include('partials.seo.tool-faq', ['tool' => 'convert'])
        </div>
    </div>

    <div class="mb-10">
        <h2 class="text-2xl font-extrabold mb-6">Related Tools</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <a href="{{ route('tool.compress') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🗜️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Compressor</h3>
                <p class="text-xs text-gray-500">Reduce image size up to 90%</p>
            </a>
            <a href="{{ route('tool.resize') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">↔️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Resizer</h3>
                <p class="text-xs text-gray-500">Resize by pixels or percentage</p>
            </a>
            <a href="{{ route('tool.watermark') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🖊️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Add Watermark</h3>
                <p class="text-xs text-gray-500">Protect images with text watermarks</p>
            </a>
        </div>
    </div>

    <div>
        <h2 class="text-2xl font-extrabold mb-6">Learn More</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <a href="/blog/webp-vs-jpg-vs-png" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group">
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">WebP vs JPG vs PNG: Which Format Should You Use?</h3>
                <p class="text-xs text-gray-500">Detailed comparison with real-world file size data.</p>
            </a>
            <a href="/blog/how-to-compress-images-for-web" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group">
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Complete Guide to Image Compression for the Web</h3>
                <p class="text-xs text-gray-500">Everything about formats, quality settings, and optimisation.</p>
            </a>
        </div>
    </div>
</div>
@include('partials.studio-runtime')
@endsection
