{{-- JSON-LD for a tool page, generated from config/seo_tools.php (same data as the visible answer, steps and FAQ). --}}
@php
    $t = config('seo_tools.' . $tool);
    $base = rtrim(config('app.url'), '/');
    $url = $base . $t['path'];
    $graph = [
        [
            '@type' => 'WebApplication',
            '@id' => $url . '#app',
            'name' => $t['app'],
            'alternateName' => [str_replace('CompresslyPro', 'Compressly Pro', $t['app'])],
            'url' => $url,
            'description' => $t['answer'],
            'applicationCategory' => $t['category'],
            'operatingSystem' => 'Any (runs in a web browser)',
            'browserRequirements' => 'Requires a modern browser with JavaScript (Chrome, Edge, Firefox or Safari)',
            'isAccessibleForFree' => true,
            'inLanguage' => 'en',
            'featureList' => $t['features'],
            'keywords' => implode(', ', $t['keywords']),
            'image' => $base . '/og-image.png',
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD', 'availability' => 'https://schema.org/InStock'],
            'publisher' => ['@id' => $base . '/#organization'],
        ],
        [
            '@type' => 'HowTo',
            '@id' => $url . '#howto',
            'name' => $t['question'],
            'description' => $t['answer'],
            'tool' => [['@type' => 'HowToTool', 'name' => 'A web browser']],
            'step' => collect($t['steps'])->map(fn ($s, $i) => [
                '@type' => 'HowToStep', 'position' => $i + 1, 'name' => $s[0], 'text' => $s[1], 'url' => $url . '#tool',
            ])->all(),
        ],
        [
            '@type' => 'FAQPage',
            '@id' => $url . '#faq',
            'mainEntity' => collect($t['faqs'])->map(fn ($f) => [
                '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]],
            ])->all(),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $base . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $t['name'], 'item' => $url],
            ],
        ],
        [
            '@type' => 'WebPage',
            '@id' => $url . '#webpage',
            'url' => $url,
            'name' => $t['name'] . ' | CompresslyPro',
            'isPartOf' => ['@id' => $base . '/#website'],
            'about' => ['@id' => $url . '#app'],
            'dateModified' => $modified ?? now()->toDateString(),
            'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['.cp-answer', '.cp-faq-q']],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
