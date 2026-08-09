<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class AdminMediaController extends Controller
{
    protected function getFoldersWithCounts(): array
    {
        $folders = MediaAsset::select('folder', DB::raw('count(*) as count'))
            ->whereNotNull('folder')
            ->groupBy('folder')
            ->pluck('count', 'folder')
            ->toArray();

        $systemFolders = ['general', 'category-thumbnails', 'topic-icons', 'blog-media'];
        foreach ($systemFolders as $sysFolder) {
            if (!isset($folders[$sysFolder])) {
                $folders[$sysFolder] = 0;
            }
        }

        // Include empty directories on disk so newly created empty folders display immediately
        $directories = Storage::disk('public')->directories('media');
        foreach ($directories as $dirPath) {
            $folderName = basename($dirPath);
            if (!empty($folderName) && !isset($folders[$folderName])) {
                $folders[$folderName] = 0;
            }
        }

        ksort($folders);
        return $folders;
    }

    public function index(Request $request)
    {
        $query = MediaAsset::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhere('filename', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('folder') && $request->folder !== 'all') {
            $query->where('folder', $request->folder);
        } elseif ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('format') && $request->format !== 'all') {
            $query->where('extension', strtolower($request->format));
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(24);
        $totalSize = MediaAsset::sum('file_size');
        $totalCount = MediaAsset::count();

        $folders = $this->getFoldersWithCounts();

        return view('admin.media.index', compact('assets', 'totalSize', 'totalCount', 'folders'));
    }

    public function apiIndex(Request $request)
    {
        $query = MediaAsset::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('original_name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('folder') && $request->folder !== 'all') {
            $query->where('folder', $request->folder);
        } elseif ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(30);

        return response()->json([
            'success' => true,
            'data'    => $assets->items(),
            'total'   => $assets->total(),
            'page'    => $assets->currentPage(),
            'last_page' => $assets->lastPage(),
        ]);
    }

    public function folders()
    {
        $folders = $this->getFoldersWithCounts();

        $formatted = [];
        foreach ($folders as $name => $count) {
            $formatted[] = [
                'name'  => $name,
                'label' => Str::title(str_replace('-', ' ', $name)),
                'count' => $count,
            ];
        }

        return response()->json([
            'success' => true,
            'folders' => $formatted,
        ]);
    }

    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $folderSlug = Str::slug($request->name);
        if (empty($folderSlug)) {
            $folderSlug = 'custom-folder';
        }

        // Create directory on public disk
        Storage::disk('public')->makeDirectory('media/' . $folderSlug);

        return response()->json([
            'success' => true,
            'message' => "Folder '{$folderSlug}' created successfully.",
            'folder'  => [
                'name'  => $folderSlug,
                'label' => Str::title(str_replace('-', ' ', $folderSlug)),
                'count' => 0,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files'    => 'required|array',
            'files.*'  => 'required|file|mimes:jpeg,jpg,png,webp,gif,svg,pdf|max:10240',
            'category' => 'nullable|string',
            'folder'   => 'nullable|string',
        ]);

        $uploaded = [];
        $category = $request->input('category', 'general');
        $folderInput = $request->input('folder', $category);
        $folder = Str::slug($folderInput ?: 'general');
        if (empty($folder)) {
            $folder = 'general';
        }

        // Ensure directory exists
        Storage::disk('public')->makeDirectory(($folder !== 'general') ? "media/{$folder}" : "media");

        foreach ($request->file('files') as $file) {
            $originalName = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());
            $mimeType = $file->getClientMimeType();
            $fileSize = $file->getSize();

            $slugName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
            $filename = $slugName . '-' . uniqid() . '.' . $extension;

            $subPath = ($folder !== 'general') ? "media/{$folder}" : "media";
            $path = $file->storeAs($subPath, $filename, 'public');
            $url = asset('storage/' . $path);

            $dimensions = null;
            $thumbnailPath = null;
            if (str_contains($mimeType, 'image') && $extension !== 'svg') {
                $imageInfo = @getimagesize($file->getRealPath());
                if ($imageInfo) {
                    $dimensions = $imageInfo[0] . 'x' . $imageInfo[1];
                }

                // Generate thumbnail (max 300x300, maintain aspect ratio)
                try {
                    $thumbFilename = 'thumb_' . $filename;
                    $thumbSubPath = ($folder !== 'general') ? "media/{$folder}/thumbnails" : "media/thumbnails";
                    Storage::disk('public')->makeDirectory($thumbSubPath);
                    $thumbFullPath = $thumbSubPath . '/' . $thumbFilename;

                    $img = Image::read($file->getRealPath());
                    $img->scale(300, 300);
                    $encoded = match($extension) {
                        'png' => $img->toPng(),
                        'gif' => $img->toGif(),
                        'webp' => $img->toWebp(),
                        default => $img->toJpeg(85),
                    };
                    Storage::disk('public')->put($thumbFullPath, $encoded->toString());
                    $thumbnailPath = $thumbFullPath;
                } catch (\Exception $e) {
                    // Thumbnail generation failed; continue without it
                }
            }

            $asset = MediaAsset::create([
                'filename'       => $filename,
                'original_name'  => $originalName,
                'file_path'      => $path,
                'thumbnail_path' => $thumbnailPath,
                'url'            => $url,
                'mime_type'      => $mimeType,
                'extension'      => $extension,
                'file_size'      => $fileSize,
                'dimensions'     => $dimensions,
                'alt_text'       => str_replace('-', ' ', $slugName),
                'caption'        => '',
                'category'       => $category,
                'folder'         => $folder,
            ]);

            $uploaded[] = $asset;
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => count($uploaded) . ' media asset(s) uploaded successfully.',
                'assets'   => $uploaded,
            ]);
        }

        return redirect()->route('admin.media.index', ['folder' => $folder])->with('success', count($uploaded) . ' asset(s) uploaded successfully.');
    }

    public function update(Request $request, MediaAsset $media)
    {
        $request->validate([
            'alt_text' => 'nullable|string|max:255',
            'caption'  => 'nullable|string|max:1000',
            'category' => 'nullable|string|max:100',
            'folder'   => 'nullable|string|max:100',
        ]);

        $media->update([
            'alt_text' => $request->alt_text,
            'caption'  => $request->caption,
            'category' => $request->category ?? $media->category,
            'folder'   => $request->folder ?? $media->folder,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Media metadata updated.',
                'asset'   => $media,
            ]);
        }

        return redirect()->back()->with('success', 'Media metadata updated.');
    }

    public function edit(Request $request, MediaAsset $media)
    {
        $request->validate([
            'action'   => 'required|in:crop,rotate,flip,resize,adjust',
            'x'        => 'nullable|numeric',
            'y'        => 'nullable|numeric',
            'width'    => 'nullable|numeric|min:1',
            'height'   => 'nullable|numeric|min:1',
            'angle'    => 'nullable|numeric',
            'direction'=> 'nullable|in:horizontal,vertical',
            'max_width'=> 'nullable|numeric|min:1',
            'max_height'=>'nullable|numeric|min:1',
            'brightness'=> 'nullable|numeric|min:-100|max:100',
            'contrast'  => 'nullable|numeric|min:-100|max:100',
            'blur'      => 'nullable|numeric|min:0|max:100',
            'grayscale' => 'nullable|boolean',
        ]);

        if (!str_contains($media->mime_type, 'image') || $media->extension === 'svg') {
            return response()->json([
                'success' => false,
                'message' => 'Editing is only supported for raster images.',
            ], 422);
        }

        $disk = Storage::disk('public');
        if (!$disk->exists($media->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'Original file not found on disk.',
            ], 404);
        }

        try {
            $img = Image::read($disk->path($media->file_path));

            switch ($request->action) {
                case 'crop':
                    $x = max(0, (int) $request->input('x', 0));
                    $y = max(0, (int) $request->input('y', 0));
                    $w = max(1, (int) $request->input('width', $img->width()));
                    $h = max(1, (int) $request->input('height', $img->height()));
                    $img->crop($w, $h, $x, $y);
                    break;

                case 'rotate':
                    $angle = (float) $request->input('angle', 90);
                    $img->rotate($angle);
                    break;

                case 'flip':
                    $direction = $request->input('direction', 'horizontal');
                    $img->flip($direction === 'vertical' ? 'v' : 'h');
                    break;

                case 'resize':
                    $maxW = (int) $request->input('max_width', $img->width());
                    $maxH = (int) $request->input('max_height', $img->height());
                    $img->scale($maxW, $maxH);
                    break;

                case 'adjust':
                    if ($request->filled('brightness')) {
                        $img->brightness((int) $request->input('brightness'));
                    }
                    if ($request->filled('contrast')) {
                        $img->contrast((int) $request->input('contrast'));
                    }
                    if ($request->filled('blur')) {
                        $img->blur((int) $request->input('blur'));
                    }
                    if ($request->boolean('grayscale')) {
                        $img->greyscale();
                    }
                    break;
            }

            // Encode and overwrite original
            $encoded = match($media->extension) {
                'png' => $img->toPng(),
                'gif' => $img->toGif(),
                'webp' => $img->toWebp(),
                default => $img->toJpeg(85),
            };
            $disk->put($media->file_path, $encoded->toString());

            // Regenerate thumbnail
            $this->regenerateThumbnail($media, $img);

            // Update dimensions and file size
            $newSize = $disk->size($media->file_path);
            $media->update([
                'file_size'  => $newSize,
                'dimensions' => $img->width() . 'x' . $img->height(),
            ]);

            return response()->json([
                'success'  => true,
                'message'  => 'Image edited successfully.',
                'asset'    => $media->fresh(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Edit failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function regenerateThumbnail(MediaAsset $media, $img): void
    {
        $disk = Storage::disk('public');
        $folder = $media->folder ?? 'general';
        $thumbSubPath = ($folder !== 'general') ? "media/{$folder}/thumbnails" : "media/thumbnails";
        $disk->makeDirectory($thumbSubPath);
        $thumbFilename = 'thumb_' . $media->filename;
        $thumbFullPath = $thumbSubPath . '/' . $thumbFilename;

        $thumbImg = Image::read($disk->path($media->file_path));
        $thumbImg->scale(300, 300);
        $encoded = match($media->extension) {
            'png' => $thumbImg->toPng(),
            'gif' => $thumbImg->toGif(),
            'webp' => $thumbImg->toWebp(),
            default => $thumbImg->toJpeg(85),
        };
        $disk->put($thumbFullPath, $encoded->toString());
        $media->update(['thumbnail_path' => $thumbFullPath]);
    }

    public function destroy(Request $request, MediaAsset $media)
    {
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        } elseif (Storage::exists($media->file_path)) {
            Storage::delete($media->file_path);
        }

        // Delete thumbnail if it exists
        if (!empty($media->thumbnail_path) && Storage::disk('public')->exists($media->thumbnail_path)) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Media asset deleted successfully.',
            ]);
        }

        return redirect()->route('admin.media.index')->with('success', 'Media asset deleted successfully.');
    }
}
