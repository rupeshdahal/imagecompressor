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
        'url',
        'mime_type',
        'extension',
        'file_size',
        'dimensions',
        'alt_text',
        'caption',
        'category',
    ];

    public function getUrlAttribute($value): string
    {
        if (!empty($this->filename)) {
            return asset('storage/media/' . $this->filename);
        }
        return $value ?? '';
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
