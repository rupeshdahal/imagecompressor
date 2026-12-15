@extends('layouts.page')

@section('title', 'Batch Image Compressor — Compress Multiple Images at Once, Download as ZIP | CompresslyPro')
@section('description', 'Free batch image compressor. Compress up to 100 JPG, PNG, WebP images at once in your browser — no upload — and download all files as a single ZIP. Bulk image compression online — no signup required.')
@section('keywords', 'batch image compressor, compress multiple images at once, bulk image compression, batch compress images, batch image optimizer, compress multiple photos free, bulk photo compressor, batch resize images, compress images bulk download zip, multiple image compressor online')
@section('canonical', route('tool.batch'))
@section('og_type', 'website')
@section('og_title', 'Free Batch Image Compressor — Compress 100 Images at Once')
@section('og_description', 'Add up to 100 images, compress them all in parallel in your browser, and download a ZIP file. Free, no signup, no upload.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Batch Image Compressor</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'batch'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">
            📦 Up to 100 Images · ZIP Download · Free
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Batch Compress Images <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Add <strong class="text-gray-700">up to 100 images at once</strong>, compress them all in parallel in your browser, and download everything as a single ZIP file. No upload, no signup.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'batch'])

    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'export'])
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10">
        <div class="prose max-w-none">
            @include('partials.seo.tool-steps', ['tool' => 'batch'])

            <h2>Why Use Batch Compression?</h2>
            <ul>
                <li><strong>Save time.</strong> Process a whole folder of images in one go. Ideal for e-commerce product catalogues, blog images, and portfolios.</li>
                <li><strong>Consistent quality.</strong> Every image gets the same compression settings, ensuring a uniform look across your entire image set.</li>
                <li><strong>ZIP download.</strong> Get all compressed images in a single ZIP file — no need to download them one by one.</li>
                <li><strong>Parallel processing.</strong> Images are compressed in parallel on your own device, so there is no upload wait and nothing leaves your computer.</li>
            </ul>

            <h2>Use Cases</h2>
            <table>
                <thead><tr><th>Scenario</th><th>Typical Batch Size</th><th>Recommended Quality</th></tr></thead>
                <tbody>
                    <tr><td>E-commerce product photos</td><td>10–100 images</td><td>65–75%</td></tr>
                    <tr><td>Blog post images</td><td>5–15 images</td><td>55–65%</td></tr>
                    <tr><td>Client photo delivery</td><td>up to 100 images per batch</td><td>70–80%</td></tr>
                    <tr><td>Website migration</td><td>up to 100 images per batch</td><td>60–70%</td></tr>
                    <tr><td>Social media content</td><td>5–10 images</td><td>60–70%</td></tr>
                </tbody>
            </table>

            @include('partials.seo.tool-faq', ['tool' => 'batch'])
        </div>
    </div>

    <div class="mb-10">
        <h2 class="text-2xl font-extrabold mb-6">Related Tools</h2>
        <div class="grid sm:grid-cols-3 gap-4">
            <a href="{{ route('tool.compress') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow group text-center">
                <div class="text-3xl mb-2">🗜️</div>
                <h3 class="font-bold text-sm mb-1 group-hover:text-brand-600 transition-colors">Image Compressor</h3>
                <p class="text-xs text-gray-500">Compress individual images</p>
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
</div>
@include('partials.studio-runtime')
@endsection
