<?php

namespace App\Models\Concerns;

use App\Support\PublicMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

/**
 * Removes files on the public disk when they are replaced or their record is deleted.
 * Models list their file columns in fileAttributes().
 */
trait DeletesFiles
{
    public static function bootDeletesFiles(): void
    {
        static::updated(function (Model $model) {
            foreach ($model->fileAttributes() as $attribute) {
                if ($model->wasChanged($attribute)) {
                    static::deleteStoredFiles($model->getOriginal($attribute));
                }
            }
        });

        static::deleted(function (Model $model) {
            foreach ($model->fileAttributes() as $attribute) {
                static::deleteStoredFiles($model->getAttribute($attribute));
            }
        });
    }

    /**
     * @return list<string>
     */
    abstract public function fileAttributes(): array;

    protected static function deleteStoredFiles(mixed $paths): void
    {
        $paths = array_filter(Arr::wrap($paths), function (mixed $path): bool {
            return is_string($path)
                && $path !== ''
                && ! PublicMedia::isBundledAsset($path);
        });

        if ($paths !== []) {
            Storage::disk('public')->delete($paths);
        }
    }
}
