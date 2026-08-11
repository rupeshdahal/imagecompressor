<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'original_name',
        'file_path',
        'thumbnail_path',
        'url',
        'mime_type',
        'extension',
        'file_size',
        'dimensions',
        'alt_text',
        'caption',
        'category',
        'folder',
    ];

    protected $appends = ['thumbnail_url', 'formatted_size'];

    public function getUrlAttribute($value): string
    {
        if (!empty($this->file_path)) {
            $cleanPath = ltrim(str_replace('public/', '', $this->file_path), '/');
            return asset('storage/' . $cleanPath);
        }
        if (!empty($this->filename)) {
            $folder = $this->folder ?? 'general';
            return asset('storage/media/' . ($folder !== 'general' ? $folder . '/' : '') . $this->filename);
        }
        return $value ?? '';
    }

    public function getThumbnailUrlAttribute(): string
    {
        if (!empty($this->thumbnail_path)) {
            $cleanPath = ltrim(str_replace('public/', '', $this->thumbnail_path), '/');
            return asset('storage/' . $cleanPath);
        }
        return $this->url;
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
