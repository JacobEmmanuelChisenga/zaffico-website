<?php

namespace App\Models;

use App\Enums\DocumentCategory;
use App\Models\Concerns\DeletesFiles;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'category', 'file_path', 'published_at', 'is_published'])]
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

    public function syncFileMetadata(): void
    {
        $disk = Storage::disk('public');

        if ($this->file_path && $disk->exists($this->file_path)) {
            $this->mime_type = $disk->mimeType($this->file_path) ?: null;
            $this->file_size = $disk->size($this->file_path);
        }
    }

    /**
     * Published and with no publish date, or one that has been reached.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->where(fn (Builder $query) => $query
                ->whereNull('published_at')
                ->orWhereDate('published_at', '<=', today()));
    }
}
