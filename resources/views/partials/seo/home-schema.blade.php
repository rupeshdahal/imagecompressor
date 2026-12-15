{{-- Home page JSON-LD, generated from config so it matches the visible FAQ. --}}
@php
    $base = rtrim(config('app.url'), '/');
    $tools = collect(config('seo_tools'))->values();
    $graph = [
        [
            '@type' => 'Organization', '@id' => $base . '/#organization', 'name' => 'CompresslyPro', 'alternateName' => ['Compressly Pro', 'Compressly', 'CompresslyPro.com'], 'url' => $base,
            'logo' => ['@type' => 'ImageObject', 'url' => $base . '/logo.png'],
            'description' => 'CompresslyPro builds free, private, browser-based image and PDF tools.',
        ],
        [
            '@type' => 'WebSite', '@id' => $base . '/#website', 'url' => $base, 'name' => 'CompresslyPro', 'alternateName' => ['Compressly Pro', 'Compressly', 'CompresslyPro.com'],
            'description' => 'Free online image compressor, converter, resizer, watermark and PDF tools that run in your browser.',
            'publisher' => ['@id' => $base . '/#organization'], 'inLanguage' => 'en',
        ],
        [
            '@type' => 'WebApplication', '@id' => $base . '/#app', 'name' => 'CompresslyPro', 'url' => $base,
            'alternateName' => ['Compressly Pro', 'Compressly', 'CompresslyPro Image Tools', 'Compress Free'],
            'description' => 'Free online image tools that run in your browser without uploading files: compress JPG, PNG, WebP and AVIF, convert formats, resize, crop, rotate, adjust, watermark, batch process, image to PDF and PDF to image.',
            'applicationCategory' => 'MultimediaApplication', 'applicationSubCategory' => 'Image Editing',
            'operatingSystem' => 'Any (runs in a web browser)',
            'browserRequirements' => 'Requires a modern browser with JavaScript (Chrome, Edge, Firefox or Safari)',
            'isAccessibleForFree' => true, 'inLanguage' => 'en', 'image' => $base . '/og-image.png',
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD', 'availability' => 'https://schema.org/InStock'],
            'featureList' => [
                'Compress JPG, PNG, WebP, AVIF and GIF', 'Convert between JPG, PNG, WebP and AVIF', 'Resize by percent, box or exact pixels',
                'Crop, rotate and flip', 'Brightness, contrast, saturation, blur and sharpen', 'Text and logo watermarks',
                'Batch process up to 100 images with ZIP download', 'Target file size in KB', 'Live preview and before/after slider',
                'Image to PDF and PDF to image', 'Files never leave your device', 'No signup, no watermark, no limits',
            ],
            'publisher' => ['@id' => $base . '/#organization'],
        ],
        [
            '@type' => 'ItemList', 'name' => 'CompresslyPro free image and PDF tools', 'numberOfItems' => $tools->count(),
            'itemListElement' => $tools->map(fn ($t, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $t['name'], 'url' => $base . $t['path'],
            ])->all(),
        ],
        [
            '@type' => 'HowTo', 'name' => 'How to compress or convert an image online for free',
            'description' => 'Compress, convert, resize or watermark images in your browser without uploading them.',
            'step' => [
                ['@type' => 'HowToStep', 'position' => 1, 'name' => 'Add your images', 'text' => 'Drag and drop up to 100 images, browse for them, or paste an image.'],
                ['@type' => 'HowToStep', 'position' => 2, 'name' => 'Choose your settings', 'text' => 'Pick a format and quality, or a target size, and optionally resize, crop, adjust or watermark. The live preview updates as you change settings.'],
                ['@type' => 'HowToStep', 'position' => 3, 'name' => 'Compare', 'text' => 'Hold "original" or open the before/after slider to check quality.'],
                ['@type' => 'HowToStep', 'position' => 4, 'name' => 'Download', 'text' => 'Download each file, or everything as one ZIP.'],
            ],
        ],
        [
            '@type' => 'FAQPage', '@id' => $base . '/#faq',
            'mainEntity' => collect(config('seo_home.faqs'))->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ])->all(),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
