<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AbsenEvidenceService
{
    private const UPLOAD_DIR = 'uploads/bukti-absen';

    /**
     * Simpan file bukti surat izin atau bukti perubahan ke public/uploads/bukti-absen.
     */
    public function storeFile(UploadedFile $file, string $prefix): string
    {
        $targetDir = public_path(self::UPLOAD_DIR);
        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $filename = "{$prefix}_" . time() . '_' . Str::random(8) . '.' . $ext;
        $file->move($targetDir, $filename);

        return self::UPLOAD_DIR . '/' . $filename;
    }

    /**
     * Hapus file bukti lama jika berada di dalam folder uploads/bukti-absen.
     */
    public function deleteFile(?string $relativePath): void
    {
        if (!$relativePath || !str_starts_with($relativePath, self::UPLOAD_DIR . '/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
