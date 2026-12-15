<?php

namespace App\Http\Controllers;

use App\Models\CompressionReport;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Privacy-first usage analytics.
 *
 * Files are processed in the browser and never reach the server. After a user
 * downloads a result, the browser sends only anonymous numbers: action, formats,
 * sizes, quality and dimensions. No file, file name or pixel data is ever received.
 */
class AnalyticsController extends Controller
{
    private const ACTIONS = ['compress', 'convert', 'batch', 'resize', 'watermark', 'url_compress', 'img_to_pdf', 'pdf_to_img'];

    public function collect(Request $request): Response
    {
        // Honour Do Not Track / Global Privacy Control.
        if ($request->header('DNT') === '1' || $request->header('Sec-GPC') === '1') {
            return response()->noContent();
        }

        $data = $request->validate([
            'events'                    => 'required|array|min:1|max:100',
            'events.*.action'           => 'required|string|in:' . implode(',', self::ACTIONS),
            'events.*.original_format'  => ['required', 'string', 'max:10', 'regex:/^[a-z0-9]+$/'],
            'events.*.output_format'    => ['required', 'string', 'max:10', 'regex:/^[a-z0-9]+$/'],
            'events.*.original_size'    => 'required|integer|min:0|max:2000000000',
            'events.*.compressed_size'  => 'required|integer|min:0|max:2000000000',
            'events.*.quality'          => 'nullable|integer|min:0|max:100',
            'events.*.width'            => 'nullable|integer|min:0|max:100000',
            'events.*.height'           => 'nullable|integer|min:0|max:100000',
            'batch_id'                  => 'nullable|uuid',
            'page'                      => ['nullable', 'string', 'max:120', 'regex:/^\/[a-z0-9\-\/]*$/'],
        ]);

        $ip  = $this->anonymiseIp($request->ip());
        $ua  = mb_substr((string) $request->userAgent(), 0, 250);
        $now = now();

        foreach ($data['events'] as $e) {
            $orig = (int) $e['original_size'];
            $out  = (int) $e['compressed_size'];

            CompressionReport::create([
                'action'            => $e['action'],
                'batch_id'          => $data['batch_id'] ?? null,
                'referrer'          => $data['page'] ?? null,
                'original_name'     => 'not-stored',
                'original_format'   => $e['original_format'],
                'output_format'     => $e['output_format'],
                'original_size'     => $orig,
                'compressed_size'   => $out,
                'reduction_percent' => $orig > 0 ? max(-999.9, min(100, round((1 - $out / $orig) * 100, 1))) : 0,
                'quality'           => $e['quality'] ?? 0,
                'width'             => $e['width'] ?? null,
                'height'            => $e['height'] ?? null,
                'ip_address'        => $ip,
                'user_agent'        => $ua,
            ]);
        }

        return response()->noContent();
    }

    /** Drop the host part of the address before storing it (IPv4 /24, IPv6 /48). */
    private function anonymiseIp(?string $ip): ?string
    {
        if (!$ip) {
            return null;
        }
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $p = explode('.', $ip);
            return "{$p[0]}.{$p[1]}.{$p[2]}.0";
        }
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            return implode(':', array_slice(explode(':', $ip), 0, 3)) . '::';
        }
        return null;
    }
}
