@extends('layouts.page')

@section('title', 'Compress Image from URL Free Online | CompresslyPro')
@section('description', 'Paste an image link and compress it instantly. Free online URL image compressor — no signup, no software.')
@section('canonical', route('tool.url'))
@section('og_type', 'website')
@section('og_title', 'Compress Any Image from a URL — Free Online Tool')
@section('og_description', 'Paste an image URL, pick a quality, and download the compressed file. Free, no signup.')

@section('breadcrumb')
    <li class="flex items-center gap-1.5">
        <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 font-medium" itemprop="name">Compress from URL</span>
        <meta itemprop="position" content="2">
    </li>
@endsection

@section('head')
@include('partials.seo.tool-schema', ['tool' => 'url'])
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-10">
        <div class="inline-flex items-center gap-2 bg-teal-50 text-teal-700 text-sm font-semibold px-4 py-1.5 rounded-full mb-4">🔗 Free · Paste a Link · No Signup</div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
            Compress Image from URL <span class="gradient-text">Online Free</span>
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Paste a direct link to a JPG, PNG or WebP image and get a smaller file back in seconds.
        </p>
    </div>

    @include('partials.seo.tool-answer', ['tool' => 'url'])

    <div id="tool" class="max-w-2xl mx-auto mb-14 scroll-mt-24">
        @include('partials.studio', ['tab'=>'export','url'=>true])
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/60 shadow-sm p-8 sm:p-10 mb-10 prose max-w-none">
        @include('partials.seo.tool-steps', ['tool' => 'url'])
        @include('partials.seo.tool-faq', ['tool' => 'url'])
    </div>

    <div class="grid sm:grid-cols-3 gap-4 text-center">
        <a href="{{ route('home') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow font-semibold text-sm">⚡ Instant Compress &amp; Convert</a>
        <a href="{{ route('tool.resize') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow font-semibold text-sm">📐 Resize Image</a>
        <a href="{{ route('tool.watermark') }}" class="bg-white rounded-2xl border border-gray-200/60 p-5 hover:shadow-lg transition-shadow font-semibold text-sm">🖊️ Add Watermark</a>
    </div>
</div>
@include('partials.studio-runtime')
@endsection
