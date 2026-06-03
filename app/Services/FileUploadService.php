<?php

namespace App\Services;

use Illuminate\Http\Request;

class FileUploadService
{
    public function upload(Request $request, string $field, string $directory, string $disk = 'public'): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        return $request->file($field)->store($directory, $disk);
    }
}
