@extends('layouts.page')

@section('title', 'Add Watermark to Image Free Online — Text Watermark Generator | CompresslyPro')
@section('description', 'Free online watermark tool. Add custom text watermarks to images — set position, opacity, font size, rotation, and color. Protect your photos. No signup, instant download.')
@section('keywords', 'add watermark to image free, watermark image online, watermark photo online free, text watermark generator, add watermark to photo, image watermark tool, photo watermark maker, add watermark online free, protect images with watermark, watermark pictures free, batch watermark images, watermark creator online')
@section('canonical', route('tool.watermark'))
@section('og_type', 'website')
@section('og_title', 'Free Image Watermark Tool — Add Text Watermarks to Photos Online')
@section('og_description', 'Add custom text watermarks to your images. Set position, opacity, font size and rotation. Free, no signup.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Watermark Tool</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'watermark'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-pink-50 text-pink-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            🖊️ Free · Custom Text · No Signup
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Add Watermark to Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Protect your photos with <strong class="text-gray-700">custom text watermarks</strong>. Choose position, opacity, font size, font family, and rotation. Single or tiled watermark placement.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'watermark'])

    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'watermark','wm'=>'text'])
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10">
        <div class="prose max-w-none">
            @include('partials.seo.tool-steps', ['tool' => 'watermark'])

            <h2>Watermark Options</h2>
            <table>
                <thead><tr><th>Setting</th><th>Options</th><th>Recommendation</th></tr></thead>
                <tbody>
                    <tr><td><strong>Position</strong></td><td>Center, Top-Left, Top-Right, Bottom-Left, Bottom-Right, Tile</td><td>Center or Bottom-Right for copyright. Tile for maximum protection.</td></tr>
                    <tr><td><strong>Opacity</strong></td><td>10–100%</td><td>30–50% for subtle branding. 60–80% for strong protection.</td></tr>
                    <tr><td><strong>Font Size</strong></td><td>Adjustable in pixels</td><td>Match to image size. Larger images need larger fonts.</td></tr>
                    <tr><td><strong>Rotation</strong></td><td>0–360 degrees</td><td>-30° to -45° for diagonal watermarks (harder to remove).</td></tr>
                </tbody>
            </table>

            <h2>Why Watermark Your Images?</h2>
            <ul>
                <li><strong>Protect intellectual property.</strong> Watermarks deter unauthorised use of your photographs and designs.</li>
                <li><strong>Build brand recognition.</strong> A subtle watermark with your logo or name helps viewers identify your work across the web.</li>
                <li><strong>Prove ownership.</strong> In copyright disputes, watermarked originals help establish that you are the creator.</li>
                <li><strong>Prevent image theft.</strong> Tiled watermarks are especially effective because they cover the entire image, making removal extremely difficult.</li>
            </ul>

            <h2>Watermark Best Practices</h2>
            <ul>
                <li><strong>Keep it subtle for portfolios.</strong> Use 30–40% opacity so the watermark is visible but doesn't distract from the image quality.</li>
                <li><strong>Use tile mode for proofs.</strong> When sending client proofs, use tiled watermarks that cover the entire image to prevent unauthorised use before payment.</li>
                <li><strong>Include your brand name or URL.</strong> A web address watermark doubles as marketing when images are shared.</li>
                <li><strong>Consider placement carefully.</strong> Bottom-right is conventional and less intrusive. Centre is harder to crop out.</li>
            </ul>

            @include('partials.seo.tool-faq', ['tool' => 'watermark'])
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
            <a href="{{ route('tool.img2pdf') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">📄</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image to PDF</h3>
                <p class="text-xs text-gray-500">Convert images to PDF documents</p>
            </a>
        </div>
    </div>
</div>
@include('partials.studio-runtime')
@endsection
