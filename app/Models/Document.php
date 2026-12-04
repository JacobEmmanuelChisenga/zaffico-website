<?php

namespace App\Models;

use App\Enums\DocumentCategory;
use App\Models\Concerns\DeletesFiles;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * @method static Builder<Document> published()
 */
#[Fillable(['title', 'category', 'file_path', 'mime_type', 'file_size', 'published_at', 'is_published'])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use DeletesFiles, HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => true,
    ];

    protected static function booted(): void
    {
        static::saving(function (Document $document) {
            if ($document->isDirty('file_path')) {
                $document->syncFileMetadata();
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => DocumentCategory::class,
            'published_at' => 'date',
            'is_published' => 'boolean',
            'file_size' => 'integer',
        ];
    }

    public function fileAttributes(): array
    {
        return ['file_path'];
    }

    public function isExternalFile(): bool
    {
        return str_starts_with($this->file_path, 'http://')
            || str_starts_with($this->file_path, 'https://');
    }

    public function fileUrl(): ?string
    {
        if (blank($this->file_path)) {
            return null;
        }

        if ($this->isExternalFile()) {
            return $this->file_path;
        }

        if (str_starts_with($this->file_path, 'documents/')) {
            return asset($this->file_path);
        }

        return Storage::disk('public')->url($this->file_path);
    }

    public function formattedFileSize(): ?string
    {
        if ($this->file_size === null) {
            return null;
        }

        if ($this->file_size >= 1_048_576) {
            return round($this->file_size / 1_048_576, 1).' MB';
        }

        if ($this->file_size >= 1024) {
            return round($this->file_size / 1024).' KB';
        }

        return $this->file_size.' B';
    }

    public function fileTypeLabel(): string
    {
        if ($this->mime_type === 'application/pdf') {
            return 'PDF';
        }

        if ($this->isExternalFile()) {
            return 'Link';
        }

        return strtoupper(pathinfo($this->file_path, PATHINFO_EXTENSION) ?: 'File');
    }

    public function syncFileMetadata(): void
    {
        if ($this->isExternalFile() || blank($this->file_path)) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($this->file_path)) {
            $this->mime_type = $disk->mimeType($this->file_path) ?: null;
            $this->file_size = $disk->size($this->file_path);

            return;
        }

        $fullPath = public_path($this->file_path);

        if (is_file($fullPath)) {
            $this->mime_type = mime_content_type($fullPath) ?: null;
            $this->file_size = filesize($fullPath) ?: null;
        }
    }

    /**
     * Published and with no publish date, or one that has been reached.
     */
    protected function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn (Builder $query) => $query
                ->whereNull('published_at')
                ->orWhereDate('published_at', '<=', today()));
    }
}
