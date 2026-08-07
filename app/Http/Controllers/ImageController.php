<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Encoders\GifEncoder;
use App\Models\CompressionReport;
use App\Http\Controllers\Concerns\ImageSafetyGuard;

class ImageController extends Controller
{
    use ImageSafetyGuard;
    /**
     * Maximum file size in bytes (20MB).
     */
    private const MAX_FILE_SIZE = 20 * 1024 * 1024;

    /**
     * Allowed MIME types.
     */
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /**
     * MIME to extension mapping.
     */
    private const MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /**
     * Show the home page.
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Receive a single chunk of an uploading file.
     * Chunks are stored in a temp directory keyed by upload_id.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        $request->validate([
            'chunk'       => 'required|file',
            'upload_id'   => 'required|string|max:64',
            'chunk_index' => 'required|integer|min:0',
            'total_chunks'=> 'required|integer|min:1|max:200',
        ]);

        // Sanitize upload_id: only allow alphanumeric + hyphens
        $uploadId = preg_replace('/[^a-zA-Z0-9\-]/', '', $request->input('upload_id'));
        if (empty($uploadId)) {
            return response()->json(['success' => false, 'message' => 'Invalid upload ID.'], 422);
        }

        $chunkIndex  = (int) $request->input('chunk_index');
        $totalChunks = (int) $request->input('total_chunks');
        $chunk       = $request->file('chunk');

        // Store chunk in temp location
        $chunkDir = storage_path("app/temp-uploads/{$uploadId}");
        if (!is_dir($chunkDir)) {
            mkdir($chunkDir, 0755, true);
        }

        $chunkPath = "{$chunkDir}/chunk_{$chunkIndex}";
        $chunk->move($chunkDir, "chunk_{$chunkIndex}");

        return response()->json([
            'success'      => true,
            'chunk_index'  => $chunkIndex,
            'total_chunks' => $totalChunks,
        ]);
    }

    /**
     * Assemble all chunks into a single file, then compress or convert it.
     */
    public function finalizeUpload(Request $request): JsonResponse
    {

        $request->validate([
            'upload_id'    => 'required|string|max:64',
            'total_chunks' => 'required|integer|min:1|max:200',
            'original_name'=> 'required|string|max:255',
            'action'       => 'required|string|in:compress,convert',
            'quality'      => 'nullable|integer|min:10|max:90',
            'format'       => 'nullable|string|in:original,jpg,png,webp',
        ]);

        $uploadId    = preg_replace('/[^a-zA-Z0-9\-]/', '', $request->input('upload_id'));
        $totalChunks = (int) $request->input('total_chunks');
        $action      = $request->input('action');
        $chunkDir    = storage_path("app/temp-uploads/{$uploadId}");

        // Verify all chunks present
        for ($i = 0; $i < $totalChunks; $i++) {
            if (!file_exists("{$chunkDir}/chunk_{$i}")) {
                return response()->json([
                    'success' => false,
                    'message' => "Upload incomplete. Missing chunk {$i}. Please try again.",
                ], 422);
            }
        }

        // Assemble chunks
        $originalName = $request->input('original_name');
        $ext          = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $this->cleanupChunks($chunkDir);
            return response()->json(['success' => false, 'message' => 'Invalid file type.'], 422);
        }

        $assembledPath = storage_path("app/temp-uploads/{$uploadId}/assembled.{$ext}");
        try {
            $this->streamAssembleChunks($chunkDir, $assembledPath, $totalChunks);
        } catch (\RuntimeException $e) {
            $this->cleanupChunks($chunkDir);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        // Security: validate MIME of assembled file
        $mime = mime_content_type($assembledPath);
        if (!in_array($mime, self::ALLOWED_MIMES, true)) {
            $this->cleanupChunks($chunkDir);
            return response()->json(['success' => false, 'message' => 'Invalid file type detected after assembly.'], 422);
        }

        // Validate total size
        $originalSize = filesize($assembledPath);
        if ($originalSize > self::MAX_FILE_SIZE) {
            $this->cleanupChunks($chunkDir);
            return response()->json(['success' => false, 'message' => 'File exceeds the 20MB limit.'], 422);
        }

        // Guard pixel dimensions before loading into memory
        try {
            $this->guardDimensions($assembledPath);
        } catch (\RuntimeException $e) {
            $this->cleanupChunks($chunkDir);
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        $safeName   = Str::slug(Str::limit(pathinfo($originalName, PATHINFO_FILENAME), 50, '')) ?: 'image';
        $uniqueId   = Str::random(8);
        $quality    = (int) ($request->input('quality', 50));

        try {
            if ($action === 'compress') {
                $outputExt      = self::MIME_TO_EXT[$mime] ?? 'jpg';
                $outputFilename = "compresslypro-{$safeName}.{$outputExt}";
                $outputPath     = storage_path("app/public/uploads/{$outputFilename}");

                $image   = Image::read($assembledPath);
                $encoder = $this->getEncoder($outputExt, $quality);
                $encoded = $image->encode($encoder);
                file_put_contents($outputPath, (string) $encoded);
                $compressedSize = filesize($outputPath);
                if ($compressedSize > $originalSize) {
                    @copy($assembledPath, $outputPath);
                    $compressedSize = filesize($outputPath);
                }
                $reduction      = $originalSize > 0
                    ? round((1 - $compressedSize / $originalSize) * 100, 1) : 0;
                $dimensions     = getimagesize($outputPath);

                try {
                    CompressionReport::create([
                        'original_name'     => $originalName,
                        'original_format'   => self::MIME_TO_EXT[$mime] ?? 'unknown',
                        'output_format'     => $outputExt,
                        'original_size'     => $originalSize,
                        'compressed_size'   => $compressedSize,
                        'reduction_percent' => $reduction,
                        'quality'           => $quality,
                        'width'             => $dimensions[0] ?? null,
                        'height'            => $dimensions[1] ?? null,
                        'ip_address'        => $request->ip(),
                        'user_agent'        => Str::limit($request->userAgent(), 250),
                    ]);
                } catch (\Throwable $e) { report($e); }

                $this->cleanupChunks($chunkDir);

                return response()->json([
                    'success'              => true,
                    'original_size'        => $originalSize,
                    'compressed_size'      => $compressedSize,
                    'reduction'            => $reduction,
                    'download_url'         => route('image.download', ['filename' => $outputFilename]),
                    'filename'             => $outputFilename,
                    'original_name'        => $originalName,
                    'format'               => strtoupper($outputExt),
                    'width'                => $dimensions[0] ?? null,
                    'height'               => $dimensions[1] ?? null,
                    'formatted_original'   => $this->formatBytes($originalSize),
                    'formatted_compressed' => $this->formatBytes($compressedSize),
                ]);

            } else { // convert
                $outputExt      = $request->input('format', 'jpg');
                if (!in_array($outputExt, ['jpg', 'png', 'webp'])) $outputExt = 'jpg';
                $outputFilename = "compresslypro-{$safeName}.{$outputExt}";
                $outputPath     = storage_path("app/public/uploads/{$outputFilename}");

                $image   = Image::read($assembledPath);
                $encoder = $this->getEncoder($outputExt, 90);
                $encoded = $image->encode($encoder);
                file_put_contents($outputPath, (string) $encoded);

                $convertedSize = filesize($outputPath);
                $dimensions    = getimagesize($outputPath);

                try {
                    CompressionReport::create([
                        'original_name'     => $originalName,
                        'original_format'   => self::MIME_TO_EXT[$mime] ?? 'unknown',
                        'output_format'     => $outputExt,
                        'original_size'     => $originalSize,
                        'compressed_size'   => $convertedSize,
                        'reduction_percent' => 0,
                        'quality'           => 90,
                        'width'             => $dimensions[0] ?? null,
                        'height'            => $dimensions[1] ?? null,
                        'ip_address'        => $request->ip(),
                        'user_agent'        => Str::limit($request->userAgent(), 250),
                    ]);
                } catch (\Throwable $e) { report($e); }

                $this->cleanupChunks($chunkDir);

                return response()->json([
                    'success'             => true,
                    'original_size'       => $originalSize,
                    'converted_size'      => $convertedSize,
                    'download_url'        => route('image.download', ['filename' => $outputFilename]),
                    'filename'            => $outputFilename,
                    'original_name'       => $originalName,
                    'format'              => strtoupper($outputExt),
                    'width'               => $dimensions[0] ?? null,
                    'height'              => $dimensions[1] ?? null,
                    'formatted_original'  => $this->formatBytes($originalSize),
                    'formatted_converted' => $this->formatBytes($convertedSize),
                ]);
            }
        } catch (\Throwable $e) {
            $this->cleanupChunks($chunkDir);
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the image. Please try again.',
            ], 500);
        }
    }

    /**
     * Remove the temp chunk directory.
     */
    private function cleanupChunks(string $dir): void
    {
        if (!is_dir($dir)) return;
        foreach (glob("{$dir}/*") as $f) { @unlink($f); }
        @rmdir($dir);
    }

    /**
     * Handle image conversion via AJAX (format change, lossless quality).
     */
    public function convert(Request $request): JsonResponse
    {

        $validated = $request->validate([
            'image'  => 'required|file|mimes:jpeg,jpg,png,webp,gif|max:20480',
            'format' => 'required|string|in:jpg,png,webp',
        ]);

        try {
            $file = $request->file('image');
            $mime = $file->getMimeType();

            if (!in_array($mime, self::ALLOWED_MIMES, true)) {
                return response()->json(['success' => false, 'message' => 'Invalid file type.'], 422);
            }

            // Guard pixel dimensions before loading into memory
            $this->guardDimensions($file->getRealPath());

            $originalSize  = $file->getSize();
            $outputExt     = $validated['format'];
            $originalName  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeName      = Str::slug(Str::limit($originalName, 50, '')) ?: 'image';
            $outputFilename = "compresslypro-{$safeName}.{$outputExt}";
            $outputPath    = storage_path("app/public/uploads/{$outputFilename}");

            $image   = Image::read($file->getRealPath());
            // Use high quality (90) for conversion to avoid degradation
            $encoder = $this->getEncoder($outputExt, 90);
            $encoded = $image->encode($encoder);
            file_put_contents($outputPath, (string) $encoded);

            $convertedSize = filesize($outputPath);
            $dimensions    = getimagesize($outputPath);

            try {
                CompressionReport::create([
                    'original_name'     => $file->getClientOriginalName(),
                    'original_format'   => self::MIME_TO_EXT[$mime] ?? 'unknown',
                    'output_format'     => $outputExt,
                    'original_size'     => $originalSize,
                    'compressed_size'   => $convertedSize,
                    'reduction_percent' => 0,
                    'quality'           => 90,
                    'width'             => $dimensions[0] ?? null,
                    'height'            => $dimensions[1] ?? null,
                    'ip_address'        => $request->ip(),
                    'user_agent'        => Str::limit($request->userAgent(), 250),
                ]);
            } catch (\Throwable $e) {
                report($e);
            }

            return response()->json([
                'success'            => true,
                'original_size'      => $originalSize,
                'converted_size'     => $convertedSize,
                'download_url'       => route('image.download', ['filename' => $outputFilename]),
                'filename'           => $outputFilename,
                'original_name'      => $file->getClientOriginalName(),
                'format'             => strtoupper($outputExt),
                'width'              => $dimensions[0] ?? null,
                'height'             => $dimensions[1] ?? null,
                'formatted_original' => $this->formatBytes($originalSize),
                'formatted_converted'=> $this->formatBytes($convertedSize),
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while converting the image. Please try again.',
            ], 500);
        }
    }

    /**
     * Handle image compression via AJAX.
     */
    public function compress(Request $request): JsonResponse
    {

        // Validate request
        $validated = $request->validate([
            'image'   => 'required|file|mimes:jpeg,jpg,png,webp,gif|max:20480', // 20MB = 20480 KB
            'quality' => 'required|integer|min:10|max:90',
            'format'  => 'nullable|string|in:original,jpg,png,webp',
        ]);

        try {
            $file = $request->file('image');

            // Double-check MIME type (security)
            $mime = $file->getMimeType();
            if (!in_array($mime, self::ALLOWED_MIMES, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file type. Only JPG, PNG, WEBP, and GIF are allowed.',
                ], 422);
            }

            // Double-check file size (security)
            if ($file->getSize() > self::MAX_FILE_SIZE) {
                return response()->json([
                    'success' => false,
                    'message' => 'File size exceeds the 10MB limit.',
                ], 422);
            }

            // Guard pixel dimensions before loading into memory
            $this->guardDimensions($file->getRealPath());

            $originalSize = $file->getSize();
            $quality = (int) $validated['quality'];
            $outputFormat = $validated['format'] ?? 'original';

            // Sanitize filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $safeName = Str::slug(Str::limit($originalName, 50, '')) ?: 'image';

            // Determine output extension
            if ($outputFormat === 'original') {
                $outputExt = self::MIME_TO_EXT[$mime] ?? 'jpg';
            } else {
                $outputExt = $outputFormat;
            }

            $outputFilename = "compresslypro-{$safeName}.{$outputExt}";
            $outputPath = storage_path("app/public/uploads/{$outputFilename}");

            // Process image with Intervention Image
            $image = Image::read($file->getRealPath());

            // Encode with the target format and quality
            $encoder = $this->getEncoder($outputExt, $quality);
            $encoded = $image->encode($encoder);

            // Write to file
            file_put_contents($outputPath, (string) $encoded);
            
            $compressedSize = filesize($outputPath);
            if ($compressedSize > $originalSize) {
                @copy($file->getRealPath(), $outputPath);
                $compressedSize = filesize($outputPath);
            }

            $reduction = $originalSize > 0
                ? round((1 - $compressedSize / $originalSize) * 100, 1)
                : 0;

            // Get image dimensions
            $dimensions = getimagesize($outputPath);

            // Save compression report
            try {
                CompressionReport::create([
                    'original_name'    => $file->getClientOriginalName(),
                    'original_format'  => self::MIME_TO_EXT[$mime] ?? 'unknown',
                    'output_format'    => $outputExt,
                    'original_size'    => $originalSize,
                    'compressed_size'  => $compressedSize,
                    'reduction_percent' => $reduction,
                    'quality'          => $quality,
                    'width'            => $dimensions[0] ?? null,
                    'height'           => $dimensions[1] ?? null,
                    'ip_address'       => $request->ip(),
                    'user_agent'       => Str::limit($request->userAgent(), 250),
                ]);
            } catch (\Throwable $e) {
                // Don't fail the request if report saving fails
                report($e);
            }

            return response()->json([
                'success'         => true,
                'original_size'   => $originalSize,
                'compressed_size' => $compressedSize,
                'reduction'       => $reduction,
                'download_url'    => route('image.download', ['filename' => $outputFilename]),
                'filename'        => $outputFilename,
                'original_name'   => $file->getClientOriginalName(),
                'format'          => strtoupper($outputExt),
                'width'           => $dimensions[0] ?? null,
                'height'          => $dimensions[1] ?? null,
                'formatted_original'   => $this->formatBytes($originalSize),
                'formatted_compressed' => $this->formatBytes($compressedSize),
            ]);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the image. Please try again.',
            ], 500);
        }
    }

    /**
     * Download a compressed image.
     */
    public function download(string $filename)
    {
        // Sanitize: only allow expected filename pattern (compresslypro-{slug}.ext)
        if (!preg_match('/^compresslypro-[a-z0-9\-]+\.(jpg|jpeg|png|webp|gif)$/i', $filename)) {
            abort(404);
        }

        $path = storage_path("app/public/uploads/{$filename}");

        if (!file_exists($path)) {
            abort(404, 'File not found or has expired.');
        }

        return response()->download($path, $filename)->deleteFileAfterSend(false);
    }

    /**
     * Get the appropriate encoder for the target format.
     */
    private function getEncoder(string $format, int $quality)
    {
        return match (strtolower($format)) {
            'jpg', 'jpeg' => new JpegEncoder(quality: $quality),
            'png'         => new PngEncoder(), // PNG is lossless, no quality parameter
            'webp'        => new WebpEncoder(quality: $quality),
            'gif'         => new GifEncoder(),
            default       => new JpegEncoder(quality: $quality),
        };
    }

    /**
     * Format bytes to human-readable string.
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $index = 0;
        $size = (float) $bytes;

        while ($size >= 1024 && $index < count($units) - 1) {
            $size /= 1024;
            $index++;
        }

        return round($size, $precision) . ' ' . $units[$index];
    }
}
