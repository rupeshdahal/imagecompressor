<?php

/**
 * Search- and answer-engine guides. Each entry renders through resources/views/blog/guide.blade.php
 * with Article, FAQPage and Breadcrumb JSON-LD generated from this array, so text and schema always match.
 * Keep claims factual; every tool runs in the visitor's browser (no upload).
 */
$privacy = 'No. CompresslyPro runs entirely in your browser, so your files are never uploaded to a server.';

return [

    'compress-image-to-100kb' => [
        'title' => 'Compress Image to 100KB Online Free | CompresslyPro',
        'meta' => 'How to compress an image to 100 KB (or 20, 50, 200 KB) for free. Set a target size, check the preview, download. Private, in your browser.',
        'h1' => 'How to Compress an Image to 100 KB (or Any Exact Size)',
        'category' => 'Compression', 'minutes' => 5, 'tool' => 'compress', 'tools' => ['compress', 'compress_jpg', 'resize'],
        'keywords' => ['compress image to 100kb', 'reduce image size to 100kb', 'compress image to 50kb', 'compress image to 200kb', 'image size reducer in kb', 'compress photo to 20kb'],
        'answer' => 'To compress an image to 100 KB, open CompresslyPro, add the image, turn on "Target file size", type 100, and download. The tool lowers JPG, WebP or AVIF quality only as far as needed to fit under 100 KB. If the file is still too large, resize it to a smaller width first. Everything runs in your browser, so nothing is uploaded.',
        'sections' => [
            ['Step-by-step: compress an image to 100 KB', '<ol><li><strong>Add the image.</strong> Open the <a href="/compress">Image Compressor</a> and drop in a JPG, PNG, WebP or other photo.</li><li><strong>Choose the output.</strong> Pick JPG or WebP. Both let the tool trade quality for size smoothly; PNG cannot be tuned this way.</li><li><strong>Turn on "Target file size".</strong> Enter 100 (KB). The tool searches for the highest quality that still fits.</li><li><strong>Check the preview.</strong> Hold "original" to compare. If it looks too soft, raise the target or resize instead.</li><li><strong>Download.</strong> The result is created locally and saved to your device.</li></ol>'],
            ['If the image will not get under 100 KB', '<p>Very large photos cannot reach 100 KB by lowering quality alone without looking blocky. In that case, shrink the pixel dimensions first:</p><ul><li>Open the <strong>Resize</strong> tab and use "Fit in box" with a longest side of 1200 px, or 800 px for thumbnails.</li><li>Then set the target size again. Fewer pixels means the same quality needs far fewer kilobytes.</li><li>Switch the output to <strong>WebP</strong>, which is usually 25–35% smaller than JPG at similar quality.</li></ul>'],
            ['What size can you expect at each resolution?', '<p>These are typical results for a normal photo saved as JPG at about 75% quality. Detailed or noisy images come out larger; flat graphics come out smaller.</p><table><thead><tr><th>Longest side</th><th>Typical JPG size</th><th>Good for</th></tr></thead><tbody><tr><td>400 px</td><td>15–40 KB</td><td>Profile photos, thumbnails</td></tr><tr><td>800 px</td><td>40–100 KB</td><td>Form uploads, blog thumbnails</td></tr><tr><td>1200 px</td><td>80–200 KB</td><td>Blog content images</td></tr><tr><td>1920 px</td><td>150–400 KB</td><td>Full-width web images</td></tr></tbody></table>'],
            ['Common reasons you need a specific size in KB', '<ul><li><strong>Government and job portals</strong> that cap passport or signature photos at 20, 50 or 100 KB.</li><li><strong>Email and chat</strong> where large attachments bounce or get recompressed.</li><li><strong>Website uploads</strong> with an upload limit.</li><li><strong>Page speed:</strong> smaller images help Largest Contentful Paint.</li></ul><p>Always check the portal\'s required <em>dimensions</em> and <em>format</em> as well as the file size, since many require JPG.</p>'],
            ['Why use an in-browser compressor?', '<p>Many online compressors upload your photo to a server. For IDs, passports and signatures that is a real privacy risk. CompresslyPro processes the image on your device, so the file never leaves it.</p>'],
        ],
        'faqs' => [
            ['How do I compress an image to exactly 100 KB?', 'Use the Target file size option and enter 100. The tool finds the highest quality that is at or under 100 KB, so the result is usually slightly below 100 KB rather than exactly 100.'],
            ['How do I reduce a photo to 50 KB or 20 KB?', 'Enter 50 or 20 as the target, and resize the image to a smaller width (for example 600 px for 50 KB, 400 px for 20 KB) so the result stays sharp.'],
            ['Can I compress a PNG to 100 KB?', 'PNG quality cannot be tuned by a target size. Convert the PNG to JPG or WebP first, or reduce its dimensions. Photos are far smaller as JPG or WebP than as PNG.'],
            ['Will the image look worse?', 'Some detail is lost at small sizes, but the live preview and the before and after comparison let you check before you download.'],
            ['Is my image uploaded?', $privacy],
        ],
        'related' => ['reduce-image-size-for-email', 'how-to-compress-images-for-web', 'resize-image-without-losing-quality'],
    ],

    'heic-to-jpg-guide' => [
        'title' => 'HEIC to JPG: Convert iPhone Photos Free | CompresslyPro',
        'meta' => 'Convert HEIC to JPG for free. What HEIC is, why it will not open, and the easiest ways to convert iPhone photos, privately in your browser.',
        'h1' => 'HEIC to JPG: How to Convert iPhone Photos',
        'category' => 'Formats', 'minutes' => 5, 'tool' => 'convert', 'tools' => ['convert', 'compress_jpg'],
        'keywords' => ['heic to jpg', 'convert heic to jpg', 'heic to jpg converter', 'iphone photo to jpg', 'open heic file', 'heic to png'],
        'answer' => 'To convert HEIC to JPG, add the photo to the CompresslyPro Image Converter, choose JPG, and download it. HEIC conversion works in browsers that can decode HEIC, such as Safari on iPhone and Mac. If your browser cannot read HEIC, switch your iPhone camera to "Most Compatible" or share the photo as JPG. Nothing is uploaded.',
        'sections' => [
            ['What is a HEIC file?', '<p>HEIC (also called HEIF) is the default photo format on modern iPhones. It stores the same picture as a JPG in roughly half the space. The catch is compatibility: many Windows apps, websites and older devices cannot open it.</p>'],
            ['Method 1: Convert HEIC to JPG in your browser', '<ol><li>Open the <a href="/convert">Image Converter</a>.</li><li>Drop in your HEIC files. You can add many at once.</li><li>Choose <strong>JPG</strong> as the output format and pick a quality of about 85%.</li><li>Download the JPGs one by one or as a ZIP.</li></ol><p><strong>Browser support matters.</strong> Browsers decode HEIC themselves, so this works where the browser can read HEIC (Safari on iPhone, iPad and Mac). If your browser cannot, the file will be rejected rather than converted wrongly, and you can use Method 2 or 3.</p>'],
            ['Method 2: Stop the iPhone from saving HEIC', '<p>On iPhone go to <strong>Settings, Camera, Formats</strong> and choose <strong>Most Compatible</strong>. New photos are saved as JPG instead of HEIC. This does not change photos you already took.</p>'],
            ['Method 3: Share as JPG', '<p>On iPhone, open Photos, tap Share and choose Options, then pick the most compatible format (or save to Files). Photos converted this way are JPG. Sending with AirDrop to a Mac and exporting as JPG also works.</p>'],
            ['HEIC vs JPG at a glance', '<table><thead><tr><th></th><th>HEIC</th><th>JPG</th></tr></thead><tbody><tr><td>File size</td><td>Smaller (about half)</td><td>Larger</td></tr><tr><td>Compatibility</td><td>Apple devices, some apps</td><td>Works everywhere</td></tr><tr><td>Transparency</td><td>Supported</td><td>Not supported</td></tr><tr><td>Best for</td><td>Saving phone storage</td><td>Sharing, uploads, websites</td></tr></tbody></table>'],
            ['Do I lose quality when converting HEIC to JPG?', '<p>JPG is a lossy format, so a conversion re-encodes the picture. At 85–90% quality the difference is hard to see. Keep your original HEIC files if you want the best archive copy.</p>'],
        ],
        'faqs' => [
            ['How do I convert HEIC to JPG for free?', 'Add the HEIC file to the CompresslyPro Image Converter, choose JPG and download. It is free, needs no signup and runs in your browser.'],
            ['Why does my HEIC file not convert?', 'HEIC is decoded by your browser. If your browser or operating system cannot decode HEIC, the file cannot be read. Try Safari, or set the iPhone camera to Most Compatible and share the photo as JPG.'],
            ['Can I convert many HEIC photos at once?', 'Yes. Add as many as you like (up to 100) and download all the JPGs as a single ZIP.'],
            ['Can I convert HEIC to PNG or WebP?', 'Yes. Choose PNG or WebP as the output format instead of JPG. WebP is usually smaller than JPG.'],
            ['Are my photos uploaded?', $privacy],
        ],
        'related' => ['webp-vs-jpg-vs-png', 'best-image-formats-for-social-media', 'compress-image-to-100kb'],
    ],

    'resize-image-without-losing-quality' => [
        'title' => 'Resize Image Without Losing Quality | CompresslyPro',
        'meta' => 'How to resize an image without losing quality: keep the aspect ratio, shrink rather than enlarge, and export at the right quality. Free tool.',
        'h1' => 'How to Resize an Image Without Losing Quality',
        'category' => 'Resizing', 'minutes' => 6, 'tool' => 'resize', 'tools' => ['resize', 'compress'],
        'keywords' => ['resize image without losing quality', 'resize photo online', 'change image dimensions', 'resize image to exact pixels', 'resize image for instagram', 'resize image keep aspect ratio'],
        'answer' => 'To resize an image without losing quality, make it smaller instead of larger, keep the aspect ratio locked, and export at a high quality such as 85–90%. Enlarging adds no detail and looks soft. In CompresslyPro, open the Resize tab, choose Percent, Fit in box or Exact, check the live preview, and download. Everything runs in your browser.',
        'sections' => [
            ['The one rule: shrink, do not enlarge', '<p>Resizing down throws away pixels you can afford to lose, so the image stays sharp. Resizing up has to invent pixels, which makes it blurry. The Resize tool does not enlarge small images unless you allow it.</p>'],
            ['Step-by-step', '<ol><li>Open the <a href="/resize">Image Resizer</a> and add your image.</li><li>Choose a method: <strong>Percent</strong> (for example 50%), <strong>Fit in box</strong> (limit the longest side, e.g. 1920 px), or <strong>Exact</strong> width and height.</li><li>Keep the aspect ratio locked so the picture is not stretched.</li><li>For Exact, choose <strong>Cover</strong> to crop to fill, <strong>Contain</strong> to pad, or Stretch.</li><li>Watch the live preview, then download.</li></ol>'],
            ['Which size should I use?', '<table><thead><tr><th>Use</th><th>Suggested size</th></tr></thead><tbody><tr><td>Blog or article image</td><td>1200–1600 px wide</td></tr><tr><td>Full-width website hero</td><td>1920 px wide</td></tr><tr><td>Thumbnails</td><td>400–800 px wide</td></tr><tr><td>Instagram square post</td><td>1080 × 1080 px</td></tr><tr><td>Instagram portrait post</td><td>1080 × 1350 px</td></tr><tr><td>Email</td><td>600–1000 px wide</td></tr></tbody></table><p>For sharp results on high-density screens, use about twice the display size.</p>'],
            ['Resize first, then compress', '<p>Resizing is the biggest file-size saver. Pixel count falls with the square of the width, so halving the width cuts the pixels to a quarter. Resize to the size you need, then compress with the <a href="/compress">Image Compressor</a> for the best balance.</p>'],
            ['Avoid these mistakes', '<ul><li>Resizing the same file repeatedly. Always start from the original.</li><li>Saving small graphics as JPG. Use PNG or WebP for text and logos.</li><li>Stretching to fit a box. Use Cover or Contain instead.</li></ul>'],
        ],
        'faqs' => [
            ['Does resizing reduce quality?', 'Making an image smaller keeps it sharp when you export at high quality. Making it larger makes it blurry because no new detail can be created.'],
            ['How do I resize an image to exact pixels?', 'Use the Exact option in the Resize tab and enter the width and height. Choose Cover to crop to fill, Contain to pad, or Stretch.'],
            ['How do I resize several images at once?', 'Add them all, set the resize options once, and download everything as a ZIP.'],
            ['Is my image uploaded?', $privacy],
        ],
        'related' => ['how-to-compress-images-for-web', 'best-image-formats-for-social-media', 'compress-image-to-100kb'],
    ],

    'compress-png-without-losing-quality' => [
        'title' => 'Compress PNG Without Losing Quality | CompresslyPro',
        'meta' => 'How to make PNG files smaller. Why PNGs are large, when to switch to WebP or JPG, and how colour reduction shrinks graphics. Free and private.',
        'h1' => 'How to Compress a PNG Without Losing Quality',
        'category' => 'Compression', 'minutes' => 6, 'tool' => 'compress', 'tools' => ['compress', 'convert', 'compress_webp'],
        'keywords' => ['compress png', 'compress png without losing quality', 'reduce png file size', 'png compressor online', 'make png smaller', 'png to webp'],
        'answer' => 'To make a PNG smaller, add it to the CompresslyPro Image Compressor and choose PNG output, which reduces the colour palette (8–256 colours, following the quality slider) to shrink graphics and logos with little visible change. For photos, convert to WebP or JPG instead, which is far smaller. PNG itself is lossless, so large savings need colour reduction or a different format. Nothing is uploaded.',
        'sections' => [
            ['Why are PNG files so big?', '<p>PNG is a lossless format. It stores every pixel exactly, which is perfect for logos, screenshots and text, but heavy for photographs. A photo saved as PNG is often 5 to 10 times larger than the same photo as JPG or WebP.</p>'],
            ['Option 1: Shrink the PNG with colour reduction', '<p>Graphics, icons and screenshots rarely need millions of colours. The PNG output in the <a href="/compress">Image Compressor</a> reduces the image to a colour palette (between 8 and 256 colours, set by the quality slider) with dithering, which can cut simple graphics dramatically. It keeps the plain lossless PNG if that turns out smaller, and it keeps transparency. Because palette reduction is technically lossy, check the live preview.</p>'],
            ['Option 2: Switch to WebP or JPG', '<ul><li><strong>Photos:</strong> convert to JPG or WebP. Expect a large saving.</li><li><strong>Graphics that need transparency:</strong> WebP keeps transparency and is usually much smaller than PNG.</li><li><strong>Logos and text with few colours:</strong> stay with PNG (or SVG if you have the vector).</li></ul><p>Use the <a href="/convert">Image Converter</a> to switch format in one step.</p>'],
            ['Option 3: Reduce the dimensions', '<p>Resize the image to the size it will actually be displayed. A 4000 px screenshot shown at 1000 px wastes 16 times the pixels.</p>'],
            ['Which should I choose?', '<table><thead><tr><th>Image type</th><th>Best choice</th></tr></thead><tbody><tr><td>Photo</td><td>WebP or JPG</td></tr><tr><td>Screenshot with text</td><td>PNG with colour reduction, or WebP</td></tr><tr><td>Logo or icon with transparency</td><td>PNG (palette) or WebP</td></tr><tr><td>Illustration with gradients</td><td>WebP</td></tr></tbody></table>'],
        ],
        'faqs' => [
            ['Can I compress a PNG without losing any quality?', 'Strictly lossless PNG savings are small. Large reductions come from reducing colours (slightly lossy), resizing, or converting to WebP or JPG.'],
            ['Does PNG compression keep transparency?', 'Yes, the palette PNG output keeps transparency. If you convert to JPG, transparent areas are filled with the background colour you choose.'],
            ['Is WebP better than PNG?', 'For web use, usually yes: WebP is typically much smaller and also supports transparency. All current major browsers support it.'],
            ['Is my PNG uploaded?', $privacy],
        ],
        'related' => ['webp-vs-jpg-vs-png', 'how-to-compress-images-for-web', 'core-web-vitals-image-optimization'],
    ],

    'compresslypro-free-image-compressor' => [
        'title' => 'CompresslyPro (Compressly Pro): Free Image Compressor',
        'meta' => 'CompresslyPro, also written Compressly Pro, is a free image compressor, converter and PDF toolkit that runs in your browser. No upload, no signup.',
        'h1' => 'CompresslyPro (Compressly Pro): The Free, Private Image Compressor',
        'category' => 'About', 'minutes' => 4, 'tool' => 'compress', 'tools' => ['compress', 'convert', 'resize', 'batch', 'watermark', 'img2pdf', 'pdf2img', 'url'],
        'keywords' => ['compresslypro', 'compressly pro', 'compressly', 'compress free', 'compresslypro image compressor', 'free image compressor no upload', 'compresslypro.com'],
        'answer' => 'CompresslyPro (also written Compressly Pro, at compresslypro.com) is a free image and PDF toolkit that runs entirely in your browser. You can compress, convert, resize, crop, watermark, batch process, and turn images into PDF and back, with a live preview. It needs no signup, adds no watermark, and never uploads your files.',
        'sections' => [
            ['What is CompresslyPro?', '<p>CompresslyPro is a set of free online tools for working with images and PDFs. People search for it in several ways, including <em>CompresslyPro</em>, <em>Compressly Pro</em>, <em>Compressly</em> and "compress free". They all lead to the same site: <a href="/">compresslypro.com</a>.</p>'],
            ['What can you do with it?', '<ul><li><a href="/compress">Compress images</a> (JPG, PNG, WebP, AVIF, GIF) with a quality slider or a target size in KB.</li><li><a href="/convert">Convert formats</a> between JPG, PNG, WebP and AVIF.</li><li><a href="/resize">Resize</a>, crop, rotate and adjust photos.</li><li><a href="/batch-compress">Batch compress</a> up to 100 images and download a ZIP.</li><li><a href="/watermark">Add text or logo watermarks</a>.</li><li><a href="/image-to-pdf">Image to PDF</a> and <a href="/pdf-to-image">PDF to image</a>.</li><li><a href="/compress-from-url">Compress an image from a link</a>.</li></ul>'],
            ['How is it different?', '<p><strong>Your files never leave your device.</strong> The tools run in your browser using Web Workers, so there is no upload, no waiting on a server and no copy of your photo stored anywhere. A live preview shows the real compressed result as you move a slider, and a before and after comparison lets you check quality before downloading.</p>'],
            ['Is it really free?', '<p>Yes. There is no signup, no watermark added to your images and no daily limit. Each file can be up to 100 MB and you can add up to 100 files at once, depending on your device\'s memory.</p>'],
            ['What data does CompresslyPro collect?', '<p>Only anonymous usage numbers after a download: which tool was used, file formats, sizes, quality and dimensions, with a shortened IP address. It never receives file names or file contents, and honours Do Not Track. See the <a href="/privacy-policy">privacy policy</a>.</p>'],
        ],
        'faqs' => [
            ['What is CompresslyPro?', 'CompresslyPro is a free set of image and PDF tools that run in your browser: compress, convert, resize, crop, watermark, batch process, image to PDF and PDF to image. Files are never uploaded.'],
            ['Is Compressly Pro the same as CompresslyPro?', 'Yes. Compressly Pro and CompresslyPro are two spellings of the same site, compresslypro.com.'],
            ['Is CompresslyPro free?', 'Yes. It is free with no signup, no watermark and no daily limit.'],
            ['Is CompresslyPro safe for private photos?', 'Yes. Files are processed locally in your browser and never uploaded to a server.'],
            ['Where can I use CompresslyPro?', 'Open compresslypro.com in any modern browser on your phone, tablet or computer.'],
        ],
        'related' => ['how-to-compress-images-for-web', 'compress-image-to-100kb', 'webp-vs-jpg-vs-png'],
    ],
];
