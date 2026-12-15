<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * /llms.txt and /llms-full.txt: concise, factual, plain-text descriptions of the site for AI assistants,
 * generated from the same config that drives the page content and JSON-LD.
 */
class LlmsController extends Controller
{
    private const ABOUT = 'CompresslyPro is a free set of image and PDF tools that run entirely in the visitor\'s browser. Files are never uploaded to a server. No signup, no watermark, no daily limit.';

    public function index(): Response
    {
        $base = $this->base();
        $out = "# CompresslyPro\n\n> " . self::ABOUT . "\n\nAlso known as: Compressly Pro, Compressly, CompresslyPro.com. Site: {$base}\n\n";
        $out .= "Key facts: up to 100 files per batch, up to 100 MB per file, output JPG / PNG / WebP / AVIF, live preview, target file size in KB, ZIP download, image to PDF and PDF to image.\n\n";
        $out .= "## Tools\n\n";
        foreach (config('seo_tools') as $t) {
            $out .= "- [{$t['name']}]({$base}{$t['path']}): " . $this->firstSentence($t['answer']) . "\n";
        }
        $out .= "\n## Guides\n\n";
        foreach ($this->guides() as [$title, $path]) {
            $out .= "- [{$title}]({$base}{$path})\n";
        }
        $out .= "\n## Optional\n\n- [Full reference for AI assistants]({$base}/llms-full.txt)\n- [About]({$base}/about)\n- [Privacy policy]({$base}/privacy-policy)\n- [Sitemap]({$base}/sitemap.xml)\n";

        return $this->text($out);
    }

    public function full(): Response
    {
        $base = $this->base();
        $out = "# CompresslyPro: full reference\n\n> " . self::ABOUT . "\n\nAlso known as: Compressly Pro, Compressly, CompresslyPro.com.\n\n";
        $out .= "## Privacy model\n\nEvery tool runs in the browser using Web Workers, canvas and, for PDFs, pdf.js. Files never leave the device and are never stored by CompresslyPro. After a download the browser sends anonymous numbers only (tool, formats, sizes, quality, dimensions), never file names or contents, and Do Not Track / Global Privacy Control are honoured.\n\n";
        $out .= "## Supported formats\n\nInput: JPG, PNG, WebP, AVIF, GIF, BMP, HEIC (where the browser can decode it), PDF (PDF to Image). Output: JPG, PNG, WebP, AVIF (where the browser can encode it), PDF. Animated GIFs are kept unchanged unless another format is chosen.\n\n";
        $out .= "## Limits\n\nUp to 100 files per batch and 100 MB per file; very large images need more device memory.\n";
        foreach (config('seo_tools') as $t) {
            $out .= "\n---\n\n## {$t['name']}\n\nURL: {$base}{$t['path']}\n\n**{$t['question']}**\n\n{$t['answer']}\n\n### Steps\n\n";
            foreach ($t['steps'] as $i => $s) {
                $out .= ($i + 1) . ". {$s[0]}: {$s[1]}\n";
            }
            $out .= "\n### Features\n\n";
            foreach ($t['features'] as $f) {
                $out .= "- {$f}\n";
            }
            $out .= "\n### FAQ\n\n";
            foreach ($t['faqs'] as $f) {
                $out .= "**{$f[0]}**\n{$f[1]}\n\n";
            }
        }
        $out .= "\n---\n\n## General FAQ\n\n";
        foreach (config('seo_home.faqs') as $f) {
            $out .= "**{$f[0]}**\n{$f[1]}\n\n";
        }

        return $this->text($out);
    }

    private function guides(): array
    {
        $new = collect(config('seo_guides'))->map(fn ($g, $slug) => [$g['h1'], '/blog/' . $slug])->values()->all();

        return array_merge($new, [
            ['How to compress images for the web', '/blog/how-to-compress-images-for-web'],
            ['WebP vs JPG vs PNG', '/blog/webp-vs-jpg-vs-png'],
            ['Reduce image size for email', '/blog/reduce-image-size-for-email'],
            ['Core Web Vitals and image optimization', '/blog/core-web-vitals-image-optimization'],
            ['Image SEO best practices', '/blog/image-seo-best-practices'],
            ['Convert images to PDF guide', '/blog/convert-images-to-pdf-guide'],
            ['How to add a watermark to photos', '/blog/how-to-add-watermark-to-photos'],
            ['Batch image compression workflow', '/blog/batch-image-compression-workflow'],
        ]);
    }

    private function firstSentence(string $text): string
    {
        return preg_match('/^.+?[.!?](?=\s|$)/u', $text, $m) ? $m[0] : $text;
    }

    private function base(): string
    {
        return rtrim(config('app.url'), '/');
    }

    private function text(string $body): Response
    {
        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
