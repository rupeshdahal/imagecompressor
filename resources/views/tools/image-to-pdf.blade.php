@extends('layouts.page')

@section('title', 'Image to PDF Converter Free Online — JPG PNG WebP to PDF | CompresslyPro')
@section('description', 'Free image to PDF converter online. Convert JPG, PNG, WebP to PDF instantly. Merge multiple images into one PDF with custom page size (A4, Letter) and orientation. No signup.')
@section('keywords', 'image to pdf, jpg to pdf, png to pdf, convert image to pdf online free, jpg to pdf converter free, convert jpg to pdf, png to pdf online, merge images to pdf, photos to pdf, multiple images to pdf, image to pdf free online, jpg to pdf free, jpg to pdf without watermark, convert photos to pdf')
@section('canonical', route('tool.img2pdf'))
@section('og_type', 'website')
@section('og_title', 'Free Image to PDF Converter — Merge Multiple Images into One PDF')
@section('og_description', 'Convert JPG, PNG, WebP images to PDF. Merge multiple images into one document. Choose page size, orientation, and margins. Free online tool.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Image to PDF</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'img2pdf'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-amber-50 text-amber-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            📄 Free · Multi-Image · No Signup
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Convert Images to PDF <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Turn <strong class="text-gray-700">JPG, PNG, and WebP images</strong> into professional PDF documents. Merge multiple images into a single PDF with custom page size, orientation, and margins.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'img2pdf'])

    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.img2pdf')
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10">
        <div class="prose max-w-none">
            @include('partials.seo.tool-steps', ['tool' => 'img2pdf'])

            <h2>Supported Image Formats</h2>
            <table>
                <thead><tr><th>Format</th><th>Extension</th><th>Best For</th></tr></thead>
                <tbody>
                    <tr><td><strong>JPEG</strong></td><td>.jpg, .jpeg</td><td>Photographs, scanned documents</td></tr>
                    <tr><td><strong>PNG</strong></td><td>.png</td><td>Screenshots, graphics with transparency</td></tr>
                    <tr><td><strong>WebP</strong></td><td>.webp</td><td>Modern web images, smaller file sizes</td></tr>
                </tbody>
            </table>

            <h2>Page Size Options</h2>
            <table>
                <thead><tr><th>Size</th><th>Dimensions (mm)</th><th>Common Use</th></tr></thead>
                <tbody>
                    <tr><td><strong>A4</strong></td><td>210 × 297</td><td>Standard documents worldwide</td></tr>
                    <tr><td><strong>Letter</strong></td><td>216 × 279</td><td>Standard in North America</td></tr>
                    <tr><td><strong>A3</strong></td><td>297 × 420</td><td>Posters, presentations</td></tr>
                    <tr><td><strong>Legal</strong></td><td>216 × 356</td><td>Legal contracts, forms</td></tr>
                </tbody>
            </table>

            <h2>Common Use Cases</h2>
            <ul>
                <li><strong>Create photo books.</strong> Merge vacation photos into a single PDF to share or print.</li>
                <li><strong>Compile scanned documents.</strong> Turn scanned pages into one organised PDF file for easy sharing and archiving.</li>
                <li><strong>Build portfolios.</strong> Combine design work or photographs into a professional PDF portfolio.</li>
                <li><strong>Email attachments.</strong> Instead of attaching multiple images, send one PDF — it's more professional and easier to manage.</li>
                <li><strong>Print preparation.</strong> Arrange images on standard paper sizes for consistent printing.</li>
            </ul>

            @include('partials.seo.tool-faq', ['tool' => 'img2pdf'])
        </div>
    </div>

    <div class="mb-10">
        <h2 class="text-2xl font-extrabold mb-6">Related Tools</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <a href="{{ route('tool.pdf2img') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🖼️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">PDF to Image</h3>
                <p class="text-xs text-gray-500">Extract images from PDF files</p>
            </a>
            <a href="{{ route('tool.compress') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🗜️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Compressor</h3>
                <p class="text-xs text-gray-500">Compress before converting to PDF</p>
            </a>
            <a href="{{ route('tool.convert') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🔄</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Converter</h3>
                <p class="text-xs text-gray-500">Convert between JPG, PNG, WebP</p>
            </a>
        </div>
    </div>
</div>
@include('partials.studio-runtime', ['pdf'=>true])
@endsection
