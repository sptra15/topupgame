<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MediaFile extends Model
{
    use HasFactory;

    public const TYPE_IMAGE = 'image';
    public const TYPE_VIDEO = 'video';
    public const TYPE_DOCUMENT = 'document';
    public const TYPE_OTHER = 'other';

    protected $fillable = [
        'media_folder_id',
        'uploaded_by',
        'disk',
        'title',
        'original_name',
        'file_name',
        'path',
        'url',
        'mime_type',
        'extension',
        'type',
        'size_bytes',
        'width',
        'height',
        'alt_text',
        'is_used',
        'metadata_json',
    ];

    protected $casts = [
        'media_folder_id' => 'integer',
        'uploaded_by' => 'integer',
        'size_bytes' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'is_used' => 'boolean',
        'metadata_json' => 'array',
    ];

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'media_folder_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeType(Builder $query, ?string $type): Builder
    {
        if (blank($type)) {
            return $query;
        }

        return $query->where('type', $type);
    }

    public function scopeFolder(Builder $query, mixed $folderId): Builder
    {
        if (blank($folderId)) {
            return $query;
        }

        if ($folderId === 'none') {
            return $query->whereNull('media_folder_id');
        }

        return $query->where('media_folder_id', $folderId);
    }

    public function publicUrl(): string
    {
        if (filled($this->url)) {
            return (string) $this->url;
        }

        return asset('storage/'.ltrim((string) $this->path, '/'));
    }

    public function humanSize(): string
    {
        $bytes = max((int) $this->size_bytes, 0);

        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2, ',', '.').' GB';
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2, ',', '.').' KB';
        }

        return $bytes.' B';
    }

    public function dimensionLabel(): string
    {
        if ($this->width && $this->height) {
            return $this->width.' × '.$this->height.' px';
        }

        return '-';
    }
}
