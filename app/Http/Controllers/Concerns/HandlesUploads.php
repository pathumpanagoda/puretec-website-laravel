<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

trait HandlesUploads
{
    /**
     * Store an uploaded image into public/uploads (or a subdirectory) and return its relative URL.
     */
    protected function storeUploadedImage(UploadedFile $file, string $subDir = ''): string
    {
        return $this->storeUploadedFile($file, $subDir);
    }

    /**
     * Store any uploaded file into public/uploads (or a subdirectory) and return its relative URL.
     */
    protected function storeUploadedFile(UploadedFile $file, string $subDir = ''): string
    {
        $relativeDir = 'uploads'.($subDir ? '/'.trim($subDir, '/') : '');
        $destinationDir = public_path($relativeDir);

        if (! File::isDirectory($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $filename = generate_cuid(16).'_'.time().'_'.random_int(100, 999).($ext ? '.'.$ext : '');
        $file->move($destinationDir, $filename);

        return $relativeDir.'/'.$filename;
    }

    /**
     * Delete a previously uploaded file from public/.
     */
    protected function deleteUploadedFile(?string $imageUrl): void
    {
        if (! $imageUrl) {
            return;
        }

        $filepath = public_path($imageUrl);
        if (File::exists($filepath)) {
            File::delete($filepath);
        }
    }
}
