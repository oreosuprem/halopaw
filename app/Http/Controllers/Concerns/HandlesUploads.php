<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesUploads
{
    protected function saveUpload(UploadedFile $file, string $folder): string
    {
        $folder = trim(str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $folder), DIRECTORY_SEPARATOR);
        $directory = public_path('uploads' . DIRECTORY_SEPARATOR . $folder);

        File::ensureDirectoryExists($directory, 0775, true);

        $ext = $file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $ext;
        $targetPath = $directory . DIRECTORY_SEPARATOR . $filename;

        if (is_writable($directory)) {
            $file->move($directory, $filename);
        } else {
            // Windows/OneDrive directories often carry the read-only attribute even when writable;
            // write file contents directly before falling back.
            $bytes = @file_put_contents($targetPath, $file->getContent());
            if ($bytes === false) {
                $stored = $file->storeAs('uploads/' . str_replace(DIRECTORY_SEPARATOR, '/', $folder), $filename, 'public');
                return 'storage/' . ltrim($stored, '/');
            }
        }

        return 'uploads/' . str_replace(DIRECTORY_SEPARATOR, '/', $folder) . '/' . $filename;
    }

    protected function removeUpload(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }
        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
