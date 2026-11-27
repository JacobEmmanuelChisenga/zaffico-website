<?php

namespace App\Filament\Support;

use App\Support\PublicMedia;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;

class FileUploads
{
    public static function publicImage(FileUpload $field): FileUpload
    {
        return $field->getUploadedFileUsing(function (BaseFileUpload $component, string $file, string|array|null $storedFileNames): ?array {
            if ($meta = PublicMedia::uploadedFileMeta($file)) {
                return $meta;
            }

            return $component->getUploadedFile($file, $storedFileNames);
        });
    }
}
