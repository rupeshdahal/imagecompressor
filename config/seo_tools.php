<?php

/**
 * Single source of truth for every tool page's answer box, steps, FAQ and JSON-LD.
 * The visible text and the structured data are rendered from the same array so they can never drift apart.
 * Keep claims factual: everything runs in the visitor's browser (no uploads).
 */

$privacy = 'No. CompresslyPro runs entirely in your browser, so your files are never uploaded to any server. They stay on your device.';
$free = 'Yes. CompresslyPro is completely free with no signup, no watermark added to your files, and no daily limit.';
$limits = 'Each file can be up to 100 MB and you can add up to 100 files at once. Very large images need more memory, so the practical limit depends on your device.';

return [

    'compress' => [
        'title' => 'Compress Image Online Free — Image Compressor | CompresslyPro', 'meta' => 'Compress JPG, PNG, WebP and GIF online for free. Live preview, target size in KB and batch ZIP. Runs in your browser, so nothing is uploaded.',
        'route' => 'tool.compress', 'path' => '/compress', 'name' => 'Image Compressor',
        'app' => 'CompresslyPro Image Compressor', 'category' => 'MultimediaApplication',
        'question' => 'How do I compress an image online for free?',
        'answer' => 'Open CompresslyPro, drop in your JPG, PNG, WebP or GIF, and move the quality slider while watching the live preview. The compressed file is created in your browser, so nothing is uploaded. Typical photos get 50–80% smaller with little visible change. Then download the file, or a ZIP for many images.',
        'steps' => [
            ['Add your images', 'Drag and drop JPG, PNG, WebP, AVIF, GIF or BMP files onto the tool, click to browse, or paste an image. Up to 100 files at once.'],
            ['Pick quality or a target size', 'Use the quality slider, a preset (Smallest, Balanced, High quality) or set a target file size in KB. The live preview shows the result at the real compression level.'],
            ['Compare and download', 'Hold "original" or open the before/after slider to check quality, then download each file or all of them as one ZIP.'],
        ],
        'features' => ['Compress JPG, PNG, WebP, AVIF and GIF', 'Live preview at real quality', 'Target file size in KB', 'Before and after comparison slider', 'Batch compress up to 100 images with ZIP download', 'Resize, crop, rotate and watermark in the same tool', 'Runs in your browser, no upload', 'Free, no signup'],
        'faqs' => [
            ['Is the image compressor really free?', $free],
            ['Are my images uploaded to a server?', $privacy],
            ['How much smaller will my image get?', 'It depends on the image and format. Photos saved as JPG or WebP often shrink by 50–80%, PNG graphics by 30–70% with palette reduction, and already-optimised files by much less. The tool never makes a file bigger: if re-encoding does not help, it keeps your original.'],
            ['Can I compress an image to a specific size like 100 KB or 200 KB?', 'Yes. Turn on "Target file size", enter the size in KB, and the tool searches for the highest quality that fits under it (for JPG, WebP and AVIF).'],
            ['What is the maximum file size?', $limits],
            ['Does it keep or remove EXIF metadata?', 'Re-encoded images do not carry the original EXIF data (camera model, GPS location, timestamps), which also helps privacy and file size.'],
        ],
        'keywords' => ['image compressor', 'compress image online', 'reduce image size', 'compress jpg', 'compress png', 'compress image to 100kb', 'compress image without losing quality', 'free image compressor no upload'],
        'related' => ['compress_jpg', 'compress_webp', 'batch', 'convert', 'resize'],
    ],

    'compress_jpg' => [
        'title' => 'JPG Compressor — Reduce JPEG Size Online | CompresslyPro', 'meta' => 'Reduce JPG and JPEG file size online with a live quality preview. Free, no signup, and your photos never leave your browser.',
        'route' => 'tool.compress.jpg', 'path' => '/compress-jpg', 'name' => 'JPG Compressor',
        'app' => 'CompresslyPro JPG Compressor', 'category' => 'MultimediaApplication',
        'question' => 'How do I reduce the size of a JPG or JPEG file?',
        'answer' => 'Drop your JPG into CompresslyPro, choose a quality between 60% and 80% for photos, and check the live preview. The JPG is re-encoded in your browser with nothing uploaded, usually cutting the file size by half or more. Download the smaller JPG, or switch the output to WebP for even smaller files.',
        'steps' => [
            ['Add your JPG files', 'Drag in one or many JPG/JPEG photos. They are read locally and never leave your device.'],
            ['Set the JPG quality', 'For web photos 70–80% is a good balance; for email or thumbnails try 55–65%. Watch the live preview as you move the slider.'],
            ['Download the smaller JPG', 'Compare with the original, then download individually or as a ZIP.'],
        ],
        'features' => ['JPG and JPEG compression', 'Quality slider and presets', 'Target size in KB', 'Resize while compressing', 'Runs in your browser, no upload', 'Free, no signup'],
        'faqs' => [
            ['What JPG quality should I use?', '75–80% is the sweet spot for web photos: visually close to the original at a fraction of the size. Use 85–92% for print or portfolios, and 50–65% for email attachments and thumbnails.'],
            ['Does compressing a JPG reduce quality?', 'JPG is a lossy format, so every re-encode discards some detail. At 75–80% the difference is rarely visible, and you can verify it with the live preview and comparison slider before downloading.'],
            ['Are my photos uploaded?', $privacy],
            ['How do I make a JPG smaller than 200 KB?', 'Turn on "Target file size", enter 200, and the tool lowers quality only as far as needed. If it is still too large, also resize the image to a smaller width such as 1600 px.'],
            ['Is it free?', $free],
        ],
        'keywords' => ['compress jpg', 'compress jpeg', 'reduce jpg size', 'jpg compressor online', 'jpeg optimizer', 'compress jpg to 200kb', 'shrink jpeg'],
        'related' => ['compress', 'compress_webp', 'convert', 'resize'],
    ],

    'compress_webp' => [
        'title' => 'WebP Compressor — Reduce WebP Size Online | CompresslyPro', 'meta' => 'Compress WebP images or convert JPG and PNG to WebP online. Live preview, free, and processed privately in your browser.',
        'route' => 'tool.compress.webp', 'path' => '/compress-webp', 'name' => 'WebP Compressor',
        'app' => 'CompresslyPro WebP Compressor', 'category' => 'MultimediaApplication',
        'question' => 'How do I compress WebP images online?',
        'answer' => 'Add your WebP files to CompresslyPro, set a quality of about 75–80%, and confirm the result in the live preview. Compression happens in your browser, so nothing is uploaded. WebP is typically 25–35% smaller than JPG at similar quality, which improves page speed and Core Web Vitals.',
        'steps' => [
            ['Add WebP images', 'Drop in WebP files (or JPG/PNG to convert them to WebP at the same time).'],
            ['Choose WebP quality', 'Use 75–80% for photos and higher for graphics with sharp text. The preview updates live.'],
            ['Download', 'Save the optimised WebP files individually or as a ZIP.'],
        ],
        'features' => ['WebP compression and conversion', 'Live quality preview', 'Target size in KB', 'Batch processing', 'No upload, runs in your browser'],
        'faqs' => [
            ['Is WebP smaller than JPG?', 'Usually yes: at comparable visual quality WebP files are commonly 25–35% smaller than JPG, and it also supports transparency like PNG.'],
            ['Can I convert JPG or PNG to WebP here?', 'Yes. Choose WebP as the output format and the tool converts and compresses in one step.'],
            ['Which browsers support WebP?', 'All current versions of Chrome, Edge, Firefox and Safari support WebP, so it is safe to use on the web today.'],
            ['Are my files uploaded?', $privacy],
            ['Is it free?', $free],
        ],
        'keywords' => ['compress webp', 'webp compressor', 'reduce webp size', 'optimize webp images', 'jpg to webp', 'png to webp'],
        'related' => ['compress', 'convert', 'compress_jpg', 'resize'],
    ],

    'compress_gif' => [
        'title' => 'GIF Compressor — Shrink GIFs Online | CompresslyPro', 'meta' => 'Convert still GIFs to smaller WebP or PNG, with animated GIFs kept intact. Free and private: everything runs in your browser.',
        'route' => 'tool.compress.gif', 'path' => '/compress-gif', 'name' => 'GIF Compressor',
        'app' => 'CompresslyPro GIF Compressor', 'category' => 'MultimediaApplication',
        'question' => 'How do I compress a GIF without breaking the animation?',
        'answer' => 'Add your GIF to CompresslyPro. Animated GIFs are kept exactly as they are, so the animation is never broken, because browsers cannot re-encode animation frames. To shrink a GIF, choose WebP or PNG as the output, which converts a still GIF efficiently, all inside your browser with no upload.',
        'steps' => [
            ['Add your GIF', 'Drop in a GIF. If it is animated you will see an "animated GIF kept" label.'],
            ['Decide: keep or convert', 'Keep the original to preserve animation, or choose WebP/PNG/JPG to convert a still image (animated GIFs become their first frame).'],
            ['Download', 'Save the result or a ZIP of several files.'],
        ],
        'features' => ['Animated GIFs preserved', 'Convert still GIFs to WebP, PNG or JPG', 'No upload', 'Free'],
        'faqs' => [
            ['Will compressing a GIF break the animation?', 'No. Animated GIFs are passed through unchanged unless you explicitly pick another format, because browsers cannot re-encode animation frames without losing them.'],
            ['How can I make a GIF file smaller?', 'For animated GIFs, reduce the dimensions or frame count in the source tool or use a video format. For still GIFs, convert to WebP or PNG here, which is usually much smaller.'],
            ['Are my files uploaded?', $privacy],
            ['Is it free?', $free],
        ],
        'keywords' => ['compress gif', 'gif compressor', 'reduce gif size', 'gif to webp', 'optimize gif'],
        'related' => ['compress', 'convert', 'compress_webp', 'resize'],
    ],

    'convert' => [
        'title' => 'Image Converter — JPG, PNG, WebP, AVIF Online | CompresslyPro', 'meta' => 'Convert images between JPG, PNG, WebP and AVIF online for free. Batch convert with a ZIP download. Nothing is uploaded.',
        'route' => 'tool.convert', 'path' => '/convert', 'name' => 'Image Converter',
        'app' => 'CompresslyPro Image Converter', 'category' => 'MultimediaApplication',
        'question' => 'How do I convert an image from one format to another?',
        'answer' => 'Open CompresslyPro, add your image, and pick the output format: JPG, PNG, WebP or AVIF. The conversion runs in your browser, so nothing is uploaded, and the file extension changes automatically. Convert HEIC, PNG, WebP, GIF and BMP files, preview the result live, and download one file or a ZIP.',
        'steps' => [
            ['Add your image', 'Drop in JPG, PNG, WebP, AVIF, GIF, BMP (and HEIC where your browser can read it).'],
            ['Choose the output format', 'Select JPG, PNG, WebP or AVIF. Transparent images get a background colour when converting to JPG.'],
            ['Download', 'Save the converted file or all files as a ZIP.'],
        ],
        'features' => ['JPG, PNG, WebP and AVIF output', 'Transparency handling', 'Batch conversion with ZIP', 'Live preview', 'No upload'],
        'faqs' => [
            ['How do I convert PNG to JPG?', 'Add the PNG, choose JPG as the output format, pick a background colour for transparent areas, and download. The conversion happens in your browser.'],
            ['How do I convert JPG or PNG to WebP?', 'Choose WebP as the output. WebP files are typically 25–35% smaller than JPG at similar quality.'],
            ['Can I convert HEIC photos from my iPhone?', 'HEIC can be read where your browser supports decoding it (Safari does). If your browser cannot, set the iPhone camera to "Most Compatible" or export as JPG.'],
            ['Is AVIF supported?', 'AVIF output works in browsers that can encode AVIF (current Chrome and Edge). The AVIF option is disabled when your browser cannot encode it.'],
            ['Are my images uploaded?', $privacy],
            ['Is it free?', $free],
        ],
        'keywords' => ['image converter', 'convert image online', 'png to jpg', 'jpg to png', 'jpg to webp', 'png to webp', 'webp to jpg', 'heic to jpg', 'convert image format'],
        'related' => ['compress', 'compress_webp', 'resize', 'img2pdf'],
    ],

    'resize' => [
        'title' => 'Image Resizer — Resize Photos Online Free | CompresslyPro', 'meta' => 'Resize images by percent, max size or exact pixels with a live preview. Crop to fill or pad to fit. Free and private in your browser.',
        'route' => 'tool.resize', 'path' => '/resize', 'name' => 'Image Resizer',
        'app' => 'CompresslyPro Image Resizer', 'category' => 'MultimediaApplication',
        'question' => 'How do I resize an image to exact dimensions online?',
        'answer' => 'Add your image to CompresslyPro, open the Resize tab, and choose Percent, Fit in box, or Exact width and height. Exact mode can stretch, crop to fill or pad the image. Everything happens in your browser with a live preview and no upload, then you download the resized file.',
        'steps' => [
            ['Add your image', 'Drop in one or many images.'],
            ['Choose a resize method', 'Percent scales proportionally, "Fit in box" limits the longest side (e.g. 1920 px), and "Exact" sets width and height with stretch, cover or contain.'],
            ['Download', 'Check the live preview and the new dimensions, then download or save a ZIP.'],
        ],
        'features' => ['Percent, box and exact resizing', 'Aspect ratio lock', 'Crop to fill or pad to fit', 'Never enlarges small images by default', 'Batch resize with ZIP', 'No upload'],
        'faqs' => [
            ['How do I resize an image without losing quality?', 'Make the image smaller rather than larger, keep the aspect ratio locked, and export at a high quality. Enlarging an image cannot add detail, so the tool does not enlarge small images unless you allow it.'],
            ['What size should images be for the web?', 'Most content images look sharp at 1200–1920 px wide. Use about 800 px for blog thumbnails and 2x the display size for high-density screens.'],
            ['Can I resize to exact pixels like 1080 x 1080?', 'Yes. Use "Exact", enter the width and height, and choose Cover (crop to fill), Contain (pad) or Stretch.'],
            ['Are my images uploaded?', $privacy],
            ['Is it free?', $free],
        ],
        'keywords' => ['image resizer', 'resize image online', 'resize image to exact pixels', 'resize photo', 'change image dimensions', 'bulk image resizer', 'resize image for instagram'],
        'related' => ['compress', 'convert', 'batch', 'watermark'],
    ],

    'batch' => [
        'title' => 'Bulk Image Compressor — Batch Compress to ZIP | CompresslyPro', 'meta' => 'Compress up to 100 images at once and download a ZIP. One quality and format for the whole batch. Free, and nothing is uploaded.',
        'route' => 'tool.batch', 'path' => '/batch-compress', 'name' => 'Batch Image Compressor',
        'app' => 'CompresslyPro Batch Image Compressor', 'category' => 'MultimediaApplication',
        'question' => 'How do I compress many images at once?',
        'answer' => 'Drop up to 100 images into CompresslyPro at once, set one quality, format and size for the whole batch, and every file is processed in parallel in your browser. Then download everything as a single ZIP. Nothing is uploaded, so batches of photos stay private and fast.',
        'steps' => [
            ['Add up to 100 images', 'Select or drag a whole folder of images. Mixed formats are fine.'],
            ['Set the shared options', 'Choose quality, output format and optional resize, crop or watermark. Changes apply to every image.'],
            ['Download the ZIP', 'Click "Download all (ZIP)" to get every processed file in one archive with clean file names.'],
        ],
        'features' => ['Up to 100 images per batch', 'Parallel processing on your device', 'One-click ZIP download', 'Same options for every file', 'No upload'],
        'faqs' => [
            ['How many images can I compress at once?', 'Up to 100 images per batch, each up to 100 MB. Large batches use more memory on your device.'],
            ['Is batch compression free?', $free],
            ['Are my images uploaded?', $privacy],
            ['Can I convert and compress at the same time?', 'Yes. Choose an output format such as WebP and every image in the batch is converted and compressed together.'],
        ],
        'keywords' => ['batch image compressor', 'bulk image compressor', 'compress multiple images', 'compress images in bulk', 'compress multiple images to zip'],
        'related' => ['compress', 'resize', 'convert', 'watermark'],
    ],

    'watermark' => [
        'title' => 'Add Watermark to Photos Online Free | CompresslyPro', 'meta' => 'Add a text or logo watermark to photos with live preview, tiling and batch support. Free, no signup, processed in your browser.',
        'route' => 'tool.watermark', 'path' => '/watermark', 'name' => 'Watermark Tool',
        'app' => 'CompresslyPro Watermark Tool', 'category' => 'MultimediaApplication',
        'question' => 'How do I add a watermark to a photo online?',
        'answer' => 'Open CompresslyPro, add your photo, and choose a text or logo watermark in the Watermark tab. Set position, size, opacity, rotation and optional tiling while the live preview updates. The watermark is applied in your browser, so your photos are never uploaded. Download one file or a ZIP.',
        'steps' => [
            ['Add your photos', 'Drop in one image or a whole batch.'],
            ['Design the watermark', 'Type text or upload a logo, then set font, colour, opacity, size, rotation, margin and one of nine positions, or tile it across the image.'],
            ['Download', 'Check the live preview and download the watermarked images.'],
        ],
        'features' => ['Text and logo watermarks', 'Nine positions and tiling', 'Opacity, rotation, shadow, bold and italic', 'Batch watermarking with ZIP', 'No upload'],
        'faqs' => [
            ['How do I watermark many photos at once?', 'Add all the photos, design the watermark once, and it is applied to every image. Download them together as a ZIP.'],
            ['Can I use my logo as a watermark?', 'Yes. Choose "Logo", upload a PNG with a transparent background, and adjust its size and opacity.'],
            ['Are my photos uploaded?', $privacy],
            ['Is it free and does it add its own watermark?', 'It is free and never adds a CompresslyPro watermark to your images.'],
        ],
        'keywords' => ['add watermark to photo', 'watermark maker', 'text watermark online', 'logo watermark', 'bulk watermark photos', 'free watermark tool'],
        'related' => ['compress', 'resize', 'batch', 'convert'],
    ],

    'url' => [
        'title' => 'Compress Image from URL — Free Online | CompresslyPro', 'meta' => 'Paste an image link and compress it in your browser. Works with sites that allow cross-origin downloads. Free, no signup.',
        'route' => 'tool.url', 'path' => '/compress-from-url', 'name' => 'Compress Image from URL',
        'app' => 'CompresslyPro Compress Image from URL', 'category' => 'MultimediaApplication',
        'question' => 'How do I compress an image from a link?',
        'answer' => 'Paste a public image link into CompresslyPro and your browser downloads and compresses it locally. This works when the image host allows cross-origin downloads. If a site blocks it, save the image to your device and drop it into the tool instead. Nothing is sent through CompresslyPro servers.',
        'steps' => [
            ['Paste the image link', 'Enter a direct http(s) link to an image.'],
            ['Adjust the settings', 'Choose format, quality and size while watching the live preview.'],
            ['Download', 'Save the compressed image.'],
        ],
        'features' => ['Compress from a link', 'Live preview', 'No upload to our servers', 'Free'],
        'faqs' => [
            ['Why does my link fail to load?', 'Browsers only allow downloads from sites that permit it (CORS). If the host blocks it, save the image to your device and drop it into the tool.'],
            ['Are my images uploaded to your servers?', $privacy],
            ['Is it free?', $free],
        ],
        'keywords' => ['compress image from url', 'compress image link', 'optimize image url', 'online image optimizer url'],
        'related' => ['compress', 'convert', 'resize'],
    ],

    'img2pdf' => [
        'title' => 'Image to PDF Converter — JPG, PNG to PDF | CompresslyPro', 'meta' => 'Combine JPG, PNG and WebP images into one PDF. Reorder, rotate, choose A4 or Letter. Free and built in your browser.',
        'route' => 'tool.img2pdf', 'path' => '/image-to-pdf', 'name' => 'Image to PDF Converter',
        'app' => 'CompresslyPro Image to PDF Converter', 'category' => 'UtilitiesApplication',
        'question' => 'How do I convert images to a PDF?',
        'answer' => 'Add your JPG, PNG or WebP images to CompresslyPro, drag them into the order you want, choose a page size such as A4 or Letter, and click Create PDF. The PDF is built in your browser, so your images are never uploaded. Each image becomes one page and you can merge many images into one PDF.',
        'steps' => [
            ['Add and order images', 'Drop in your images, then move them earlier or later and rotate any page.'],
            ['Choose page settings', 'Pick page size (A4, Letter, A3, A5, Legal or fit to image), orientation, margin, fit mode and quality.'],
            ['Create and download the PDF', 'Click Create PDF and download the file.'],
        ],
        'features' => ['Merge many images into one PDF', 'Reorder and rotate pages', 'A4, Letter, A3, A5, Legal or fit-to-image', 'Adjustable margin and quality', 'No upload'],
        'faqs' => [
            ['How do I combine multiple images into one PDF?', 'Add all the images, arrange the order, and click Create PDF. Each image becomes a page in a single PDF.'],
            ['Are my images uploaded?', $privacy],
            ['Can I choose the page size?', 'Yes: A4, Letter, A3, A5, Legal, or fit each page to its image, with portrait, landscape or automatic orientation.'],
            ['How do I keep the PDF small?', 'Lower the image quality and the maximum image side in the settings. The PDF embeds JPEG data, so 75–85% quality keeps files compact.'],
            ['Is it free?', $free],
        ],
        'keywords' => ['image to pdf', 'jpg to pdf', 'png to pdf', 'convert images to pdf', 'combine images into pdf', 'photos to pdf', 'merge images to pdf'],
        'related' => ['pdf2img', 'compress', 'resize'],
    ],

    'pdf2img' => [
        'title' => 'PDF to Image Converter — PDF to JPG, PNG | CompresslyPro', 'meta' => 'Convert PDF pages to JPG, PNG or WebP at up to 300 DPI. Pick pages and download a ZIP. Free, and your PDF is never uploaded.',
        'route' => 'tool.pdf2img', 'path' => '/pdf-to-image', 'name' => 'PDF to Image Converter',
        'app' => 'CompresslyPro PDF to Image Converter', 'category' => 'UtilitiesApplication',
        'question' => 'How do I convert a PDF to JPG or PNG?',
        'answer' => 'Open your PDF in CompresslyPro, choose JPG, PNG or WebP, set the resolution (for example 150 DPI), select the pages you want, and click Convert. The PDF is rendered in your browser, so it is never uploaded. Download single pages or all pages as a ZIP.',
        'steps' => [
            ['Open your PDF', 'Drop in a PDF. Page thumbnails and a live preview appear.'],
            ['Choose format and DPI', 'Pick JPG, PNG or WebP, a resolution from 72 to 300 DPI, and quality.'],
            ['Select pages and convert', 'Tick the pages you want, click Convert, then download images individually or as a ZIP.'],
        ],
        'features' => ['PDF to JPG, PNG and WebP', '72 to 300 DPI', 'Page selection and live preview', 'ZIP download', 'No upload'],
        'faqs' => [
            ['Is my PDF uploaded?', 'No. The PDF is rendered in your browser using pdf.js, so the file never leaves your device.'],
            ['What DPI should I use?', '150 DPI suits screens and sharing; 200–300 DPI is better for print or small text.'],
            ['Can I convert only some pages?', 'Yes. Select just the pages you want before converting.'],
            ['Can it open password-protected PDFs?', 'Password-protected PDFs cannot be opened. Remove the password first.'],
            ['Is it free?', $free],
        ],
        'keywords' => ['pdf to image', 'pdf to jpg', 'pdf to png', 'convert pdf to images', 'pdf pages to images', 'extract images from pdf'],
        'related' => ['img2pdf', 'compress', 'convert'],
    ],
];
