<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebPage">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(settings('adsense_enabled', '0') === '1' && settings('adsense_client_id'))
    <meta name="google-adsense-account" content="{{ settings('adsense_client_id') }}">
    @endif
    @if(settings('google_site_verification'))
    <meta name="google-site-verification" content="{{ settings('google_site_verification') }}">
    @endif
    @if(settings('bing_site_verification'))
    <meta name="msvalidate.01" content="{{ settings('bing_site_verification') }}">
    @endif
    @if(settings('yandex_site_verification'))
    <meta name="yandex-verification" content="{{ settings('yandex_site_verification') }}">
    @endif
    @if(settings('baidu_site_verification'))
    <meta name="baidu-site-verification" content="{{ settings('baidu_site_verification') }}">
    @endif

    {{-- Favicon --}}
    @php($favicon = settings('favicon_url'))
    @if($favicon)
    <link rel="icon" type="image/png" href="{{ $favicon }}">
    <link rel="shortcut icon" href="{{ $favicon }}">
    @else
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icon-192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    @endif

    {{-- SEO Meta --}}
    @php($canonicalUrl = trim($__env->yieldContent('canonical', url()->current())))
    @php($siteName = settings('site_name', 'CompresslyPro'))
    @php($siteTagline = settings('site_tagline', 'Compress, Convert & Optimize Images'))
    @php($siteDescription = settings('site_description', 'Free online image tools: compress, convert, resize images. No signup required.'))
    <title>@yield('title', "{$siteName} — {$siteTagline}")</title>
    <meta name="description" content="@yield('description', $siteDescription)">
    @hasSection('keywords')<meta name="keywords" content="@yield('keywords')">@elseif(settings('meta_keywords'))<meta name="keywords" content="{{ settings('meta_keywords') }}">@endif
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="{{ $siteName }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="sitemap" type="application/xml" href="{{ url('/sitemap.xml') }}">
    <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLM-readable site guide">

    {{-- Resource Hints (LCP performance) --}}
    @php($logoUrl = settings('logo_url'))
    <link rel="preload" as="image" href="{{ $logoUrl ? $logoUrl : asset('logo.png') }}" fetchpriority="high">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', "{$siteName} — {$siteTagline}")">
    <meta property="og:description" content="@yield('og_description', $siteDescription)">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    @php($ogImage = settings('og_image_url') ?: asset('og-image.png'))
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $siteName }} — {{ $siteTagline }}">
    <meta property="og:locale" content="en_US">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ settings('twitter_card_type', 'summary_large_image') }}">
    <meta name="twitter:title" content="@yield('og_title', "{$siteName} — {$siteTagline}")">
    <meta name="twitter:description" content="@yield('og_description', $siteDescription)">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Mobile --}}
    <meta name="theme-color" content="#6366f1">
    <meta name="mobile-web-app-capable" content="yes">

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand:  { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' },
                        accent: { 50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',400:'#34d399',500:'#10b981',600:'#059669',700:'#047857',800:'#065f46',900:'#064e3b' },
                    },
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif; }
        .gradient-text { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .prose h2 { font-size: 1.35rem; font-weight: 700; margin-top: 2rem; margin-bottom: 0.75rem; color: #111827; scroll-margin-top: 80px; }
        .prose h3 { font-size: 1.15rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.5rem; color: #1f2937; scroll-margin-top: 80px; }
        .prose p, .prose li { color: #4b5563; line-height: 1.8; margin-bottom: 0.75rem; }
        .prose ul, .prose ol { padding-left: 1.5rem; margin-bottom: 1rem; }
        .prose ul { list-style: disc; }
        .prose ol { list-style: decimal; }
        .prose a { color: #6366f1; text-decoration: underline; }
        .prose strong { color: #1f2937; }
        .prose blockquote { border-left: 4px solid #c7d2fe; padding-left: 1rem; margin: 1.5rem 0; font-style: italic; color: #6b7280; }
        .prose table { width: 100%; border-collapse: collapse; margin: 1.5rem 0; display: block; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .prose th, .prose td { padding: 0.75rem 1rem; border: 1px solid #e5e7eb; text-align: left; }
        .prose th { background: #f9fafb; font-weight: 600; color: #111827; }
        .prose pre { overflow-x: auto; padding: 1rem; border-radius: 0.5rem; font-size: 0.875rem; }
        .prose img { max-width: 100%; height: auto; border-radius: 0.5rem; }
        @media (max-width: 640px) {
            .prose { font-size: 0.95rem; }
            .prose pre { padding: 0.75rem; font-size: 0.8rem; }
            .prose h2 { font-size: 1.2rem; }
            .prose h3 { font-size: 1.05rem; }
            .prose p, .prose li { line-height: 1.7; }
        }
    </style>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @yield('head')

    {{-- Google Analytics --}}
    @if(settings('google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ settings('google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ settings('google_analytics_id') }}');
    </script>
    @endif

    {{-- AdSense --}}
    @if(app()->isProduction() && settings('adsense_enabled', '0') === '1' && settings('adsense_client_id'))
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ settings('adsense_client_id') }}" crossorigin="anonymous"></script>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif

    {{-- Custom Head Code --}}
    @if(settings('custom_head_code'))
    {!! settings('custom_head_code') !!}
    @endif

    {{-- Global WebSite + Organization JSON-LD (injected on every page) --}}
    @php($schemaUrl = settings('site_url') ?: config('app.url'))
    @php($schemaLogo = $logoUrl ? $logoUrl : rtrim($schemaUrl, '/') . '/logo.png')
    @php($socialLinks = array_filter([
        settings('social_twitter'),
        settings('social_facebook'),
        settings('social_instagram'),
        settings('social_linkedin'),
        settings('social_youtube'),
        settings('social_github'),
        settings('social_discord'),
    ]))
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@graph": [
            {
                "@@type": "Organization",
                "@@id": "{{ rtrim($schemaUrl, '/') }}/#organization",
                "name": "{{ $siteName }}",
                "alternateName": ["Compressly Pro", "Compressly", "CompresslyPro.com"],
                "url": "{{ rtrim($schemaUrl, '/') }}",
                "logo": {
                    "@@type": "ImageObject",
                    "url": "{{ $schemaLogo }}",
                    "width": 512,
                    "height": 512
                },
                "description": "{{ $siteDescription }}",
                "sameAs": @json($socialLinks)
            },
            {
                "@@type": "WebSite",
                "@@id": "{{ rtrim($schemaUrl, '/') }}/#website",
                "alternateName": ["Compressly Pro", "Compressly", "CompresslyPro.com"],
                "url": "{{ rtrim($schemaUrl, '/') }}",
                "name": "{{ $siteName }}",
                "description": "{{ $siteTagline }}",
                "publisher": { "@@id": "{{ rtrim($schemaUrl, '/') }}/#organization" },
                "potentialAction": {
                    "@@type": "SearchAction",
                    "target": {
                        "@@type": "EntryPoint",
                        "urlTemplate": "{{ rtrim($schemaUrl, '/') }}/blog?q={search_term_string}"
                    },
                    "query-input": "required name=search_term_string"
                }
            }
        ]
    }
    </script>

    {{-- Per-page additional schema slot --}}
    @yield('schema')
</head>

<body class="bg-gray-50 text-gray-900 font-sans min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false, toolsDropdownOpen: false }">

    {{-- Top Announcement Bar --}}
    @if(settings('top_bar_enabled', '1') === '1')
    <div class="bg-gradient-to-r from-violet-600 via-indigo-600 to-purple-700 text-white py-1.5 px-3 text-center text-xs font-medium relative z-50 flex items-center justify-center gap-1.5 sm:gap-2 leading-none">
        <span class="inline-flex items-center gap-1 bg-white/20 text-white font-extrabold px-2 py-0.5 rounded-full text-[10px] sm:text-[11px] uppercase tracking-wider flex-shrink-0">
            🔥 Discounted Software
        </span>
        <span class="hidden md:inline">{{ settings('top_bar_text', 'Need custom software or web app development?') }}</span>
        <a href="{{ settings('top_bar_url', 'https://beginnersoft.com') }}" target="_blank" rel="noopener noreferrer" class="underline font-bold text-amber-300 hover:text-white transition-colors inline-flex items-center gap-0.5 flex-shrink-0">
            {{ settings('top_bar_link_text', 'BeginnerSoft.com →') }}
        </a>
    </div>
    @endif

    {{-- Navigation --}}
    <nav class="bg-gradient-to-r from-gray-900 via-indigo-950 to-gray-900 border-b border-indigo-800/40 sticky top-0 z-50 shadow-lg">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2.5 group flex-shrink-0">
                    <img src="{{ $logoUrl ? $logoUrl : asset('logo.png') }}" alt="{{ $siteName }}" class="w-auto transition-all flex-shrink-0 group-hover:scale-105" style="height: {{ settings('logo_height', '40') }}px">
                    <div class="flex flex-col leading-tight">
                        <span class="text-white font-bold text-base sm:text-lg tracking-tight group-hover:text-indigo-200 transition-colors">{{ $siteName }}</span>
                        <span class="text-indigo-300/70 text-[10px] sm:text-xs font-medium hidden sm:block tracking-wide">{{ settings('nav_tagline', 'Free Image Tools') }}</span>
                    </div>
                </a>

                {{-- Desktop Menu --}}
                <nav aria-label="Main navigation" class="hidden md:flex items-center gap-1">
                    <a href="{{ route('tool.compress') }}" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">Compress</a>
                    <a href="{{ route('tool.convert') }}" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">Convert</a>
                    <a href="{{ route('tool.resize') }}" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">Resize</a>
                    <a href="{{ route('tool.batch') }}" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">Batch</a>
                    
                    {{-- Tools Dropdown --}}
                    <div class="relative" @click.away="toolsDropdownOpen = false">
                        <button @click="toolsDropdownOpen = !toolsDropdownOpen" class="flex items-center gap-1 text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all focus:outline-none">
                            <span>More Tools</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': toolsDropdownOpen }" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="toolsDropdownOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute left-0 mt-2 w-52 bg-gray-900 border border-indigo-800/60 rounded-xl shadow-2xl py-2 z-50" style="display: none;">
                            <a href="{{ route('tool.compress.jpg') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">JPG Compressor</a>
                            <a href="{{ route('tool.compress.webp') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">WebP Compressor</a>
                            <a href="{{ route('tool.compress.gif') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">GIF Compressor</a>
                            <div class="my-1 border-t border-indigo-800/30"></div>
                            <a href="{{ route('tool.watermark') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">Watermark Image</a>
                            <a href="{{ route('tool.img2pdf') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">Image to PDF</a>
                            <a href="{{ route('tool.pdf2img') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">PDF to Image</a>
                            <a href="{{ route('tool.url') }}" class="block px-4 py-2 text-xs font-medium text-indigo-200/80 hover:text-white hover:bg-indigo-600/30 transition-colors">Compress from URL</a>
                        </div>
                    </div>

                    <a href="/blog" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">Blog</a>
                    <a href="/about" class="text-indigo-200/80 hover:text-white text-xs font-semibold px-3 py-2 rounded-lg hover:bg-white/10 transition-all">About</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="/#compress" class="hidden sm:flex items-center gap-1.5 bg-brand-600 hover:bg-brand-500 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all shadow-lg shadow-brand-900/40 hover:shadow-brand-600/30">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Start Free
                    </a>

                    {{-- Mobile Hamburger Toggle --}}
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-indigo-200 hover:text-white p-2 rounded-lg hover:bg-white/10 transition-colors focus:outline-none" aria-label="Toggle navigation menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="!mobileMenuOpen">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="mobileMenuOpen" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Drawer Menu --}}
            <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="md:hidden py-4 border-t border-indigo-800/40 space-y-1" style="display: none;">
                <a href="{{ route('tool.compress') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Compress Image</a>
                <a href="{{ route('tool.compress.jpg') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors pl-6">↳ JPG Compressor</a>
                <a href="{{ route('tool.compress.webp') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors pl-6">↳ WebP Compressor</a>
                <a href="{{ route('tool.compress.gif') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors pl-6">↳ GIF Compressor</a>
                <a href="{{ route('tool.convert') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Convert Format</a>
                <a href="{{ route('tool.resize') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Resize Image</a>
                <a href="{{ route('tool.batch') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Batch Compressor</a>
                <a href="{{ route('tool.watermark') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Watermark Image</a>
                <a href="{{ route('tool.img2pdf') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Image to PDF</a>
                <a href="{{ route('tool.pdf2img') }}" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">PDF to Image</a>
                <div class="pt-2 border-t border-indigo-800/30"></div>
                <a href="/blog" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">Blog & Guides</a>
                <a href="/about" class="block px-3 py-2 text-sm font-medium text-indigo-200 hover:text-white hover:bg-white/10 rounded-lg transition-colors">About Us</a>
                <div class="pt-3">
                    <a href="/#compress" class="flex items-center justify-center gap-2 bg-brand-600 hover:bg-brand-500 text-white text-sm font-bold py-2.5 px-4 rounded-xl transition-all shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Start Free Now
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Breadcrumb --}}
    @hasSection('breadcrumb')
    <nav aria-label="Breadcrumb" class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-5 pb-2">
        <ol class="flex items-center gap-1.5 text-sm text-gray-400" itemscope itemtype="https://schema.org/BreadcrumbList">
            <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                <a href="/" itemprop="item" class="hover:text-brand-600 transition-colors font-medium">
                    <span itemprop="name">Home</span>
                </a>
                <meta itemprop="position" content="1">
            </li>
            @yield('breadcrumb')
        </ol>
    </nav>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Promo Banner --}}
    @if(settings('promo_banner_enabled', '1') === '1')
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 my-10 w-full">
        <div class="relative bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-8 sm:p-10 border border-indigo-500/30 shadow-2xl overflow-hidden group">
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl group-hover:bg-indigo-500/20 transition-all"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-left">
                <div class="space-y-3 max-w-2xl">
                    <div class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-400/20 to-amber-500/20 border border-amber-400/30 text-amber-300 text-xs font-bold px-3.5 py-1 rounded-full">
                        ✨ Partner Offer · Build Any Software
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                        {{ settings('promo_banner_title', 'Build Custom Web Apps & Software at Discounted Prices') }}
                    </h2>
                    <p class="text-indigo-200/80 text-sm sm:text-base leading-relaxed">
                        {{ settings('promo_banner_text', 'Transform your ideas into high-performance web applications, mobile apps, SaaS products & enterprise software with BeginnerSoft at exclusive discounted rates.') }}
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ settings('promo_banner_url', 'https://beginnersoft.com') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-400 hover:to-orange-500 text-slate-950 font-extrabold px-7 py-4 rounded-2xl shadow-xl shadow-amber-500/20 hover:scale-105 active:scale-95 transition-all text-base">
                        {{ settings('promo_banner_cta', 'Get Free Quote on BeginnerSoft') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Footer --}}
    <footer class="bg-gradient-to-r from-gray-900 via-indigo-950 to-gray-900 border-t border-indigo-800/40 pt-14 pb-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-indigo-800/40">
                {{-- Brand --}}
                <div class="lg:col-span-1">
                    <a href="/" class="flex items-center gap-2.5 mb-3">
                        <img src="{{ $logoUrl ? $logoUrl : asset('logo.png') }}" alt="{{ $siteName }} logo" class="w-auto flex-shrink-0" style="height: 36px">
                        <div class="flex flex-col leading-tight">
                            <span class="text-white font-bold text-sm tracking-tight">{{ $siteName }}</span>
                            <span class="text-indigo-300/70 text-[10px] font-medium">{{ settings('nav_tagline', 'Free Image Tools') }}</span>
                        </div>
                    </a>
                    <p class="text-indigo-300/60 text-xs leading-relaxed max-w-xs mb-4">
                        {{ settings('about_text', $siteDescription) }}
                    </p>
                    <div class="flex items-center gap-1.5">
                        <div class="flex items-center gap-0.5">
                            @for($i=0;$i<5;$i++)<svg class="w-3.5 h-3.5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                        </div>
                        <span class="text-xs text-indigo-300/70">{{ settings('review_stars_text', '4.8/5 · 4,200+ reviews') }}</span>
                    </div>
                    {{-- Social Links --}}
                    @php($socials = array_filter([
                        'twitter' => settings('social_twitter'),
                        'facebook' => settings('social_facebook'),
                        'instagram' => settings('social_instagram'),
                        'linkedin' => settings('social_linkedin'),
                        'youtube' => settings('social_youtube'),
                        'github' => settings('social_github'),
                        'discord' => settings('social_discord'),
                    ]))
                    @if(count($socials) > 0)
                    <div class="flex items-center gap-2 mt-4">
                        @foreach($socials as $platform => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center text-indigo-300 hover:text-white transition-all">
                            @if($platform === 'twitter')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            @elseif($platform === 'facebook')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            @elseif($platform === 'instagram')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            @elseif($platform === 'linkedin')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            @elseif($platform === 'youtube')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                            @elseif($platform === 'github')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
                            @elseif($platform === 'discord')
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                            @endif
                        </a>
                        @endforeach
                    </div>
                    @endif
                </div>

                {{-- Tools --}}
                <div>
                    <h3 class="text-white font-semibold text-xs mb-3 uppercase tracking-wider">Image Tools</h3>
                    <nav aria-label="Tool links" class="space-y-2">
                        <a href="{{ route('tool.compress') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image Compressor</a>
                        <a href="{{ route('tool.batch') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Batch Compressor</a>
                        <a href="{{ route('tool.convert') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image Converter</a>
                        <a href="{{ route('tool.resize') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image Resizer</a>
                        <a href="{{ route('tool.watermark') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Watermark Tool</a>
                        <a href="{{ route('tool.img2pdf') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image to PDF</a>
                        <a href="{{ route('tool.pdf2img') }}" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">PDF to Image</a>
                    </nav>
                </div>

                {{-- Resources --}}
                <div>
                    <h3 class="text-white font-semibold text-xs mb-3 uppercase tracking-wider">Resources</h3>
                    <nav aria-label="Resource links" class="space-y-2">
                        <a href="/blog" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Blog & Guides</a>
                        <a href="/blog/how-to-compress-images-for-web" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image Compression Guide</a>
                        <a href="/blog/webp-vs-jpg-vs-png" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">WebP vs JPG vs PNG</a>
                        <a href="/blog/image-seo-best-practices" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Image SEO Tips</a>
                    </nav>
                </div>

                {{-- Company --}}
                <div>
                    <h3 class="text-white font-semibold text-xs mb-3 uppercase tracking-wider">Company</h3>
                    <nav aria-label="Company links" class="space-y-2">
                        <a href="/about" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">About Us</a>
                        <a href="/contact" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Contact Us</a>
                        <a href="/privacy-policy" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Privacy Policy</a>
                        <a href="/terms" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Terms of Service</a>
                        <a href="/sitemap" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">Sitemap</a>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="/admin" class="block text-amber-300 font-bold hover:text-white text-sm transition-colors">⚡ Admin Dashboard</a>
                            @endif
                        @else
                            <a href="/authorize" class="block text-indigo-300/40 hover:text-indigo-200 text-xs transition-colors mt-2">Admin Portal</a>
                        @endauth
                        <a href="/sitemap.xml" class="block text-indigo-300/70 hover:text-white text-sm transition-colors">XML Sitemap</a>
                    </nav>
                    <div class="mt-4 space-y-1.5 text-xs text-indigo-300/50">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-accent-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>{{ settings('files_auto_delete_text', 'Files auto-delete in 30 min') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-accent-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>{{ settings('security_badge_text', '100% secure & private') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-indigo-300/50">
                <span>{{ settings('footer_text', '© ' . date('Y') . ' ' . $siteName . '. All rights reserved.') }}</span>
                <div class="flex items-center gap-3 flex-wrap justify-center">
                    <a href="/privacy-policy" class="hover:text-white transition-colors">Privacy</a>
                    <span class="w-1 h-1 bg-indigo-600 rounded-full"></span>
                    <a href="/terms" class="hover:text-white transition-colors">Terms</a>
                    <span class="w-1 h-1 bg-indigo-600 rounded-full"></span>
                    <a href="/contact" class="hover:text-white transition-colors">Contact</a>
                    <span class="w-1 h-1 bg-indigo-600 rounded-full"></span>
                    <a href="/about" class="hover:text-white transition-colors">About</a>
                    <span class="w-1 h-1 bg-indigo-600 rounded-full"></span>
                    <a href="/sitemap" class="hover:text-white transition-colors">Sitemap</a>
                    <span class="w-1 h-1 bg-indigo-600 rounded-full"></span>
                    <a href="/sitemap.xml" class="hover:text-white transition-colors">XML Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Custom Footer Code --}}
    @if(settings('custom_footer_code'))
    {!! settings('custom_footer_code') !!}
    @endif

</body>
</html>
