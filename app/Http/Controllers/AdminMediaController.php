<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
            if (str_contains($mimeType, 'image') && $extension !== 'svg') {
                $imageInfo = @getimagesize($file->getRealPath());
                if ($imageInfo) {
                    $dimensions = $imageInfo[0] . 'x' . $imageInfo[1];
                }
            }

            $asset = MediaAsset::create([
                'filename'      => $filename,
                'original_name' => $originalName,
                'file_path'     => $path,
                'url'           => $url,
                'mime_type'     => $mimeType,
                'extension'     => $extension,
                'file_size'     => $fileSize,
                'dimensions'    => $dimensions,
                'alt_text'      => str_replace('-', ' ', $slugName),
                'caption'       => '',
                'category'      => $category,
                'folder'        => $folder,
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

    public function destroy(Request $request, MediaAsset $media)
    {
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        } elseif (Storage::exists($media->file_path)) {
            Storage::delete($media->file_path);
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
