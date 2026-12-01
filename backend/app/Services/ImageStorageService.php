<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImageStorageService
{
    /**
     * Validate an uploaded image, strip EXIF via GD re-encoding when available, resize if needed, and store on disk.
     */
    public function storeOptimizedUpload(
        UploadedFile $file,
        string $directory,
        int $maxWidth = 1600,
        int $quality = 82
    ): string {
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath)) {
            throw new InvalidArgumentException('File gambar tidak valid.');
        }

        $imageInfo = @getimagesize($realPath);

        if (! is_array($imageInfo)) {
            throw new InvalidArgumentException('Konten file bukan gambar yang valid.');
        }

        $mime = (string) ($imageInfo['mime'] ?? '');
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

        if (! in_array($mime, $allowedMimes, true)) {
            throw new InvalidArgumentException('Format gambar harus JPG, PNG, atau WebP.');
        }

        $cleanDir = 'uploads/'.trim($directory, '/');
        $disk = Storage::disk('public');

        if ($this->canUseGdWebp()) {
            $rawBytes = file_get_contents($realPath);

            if ($rawBytes !== false) {
                $encoded = $this->reencodeToWebp($rawBytes, $imageInfo[0], $imageInfo[1], $maxWidth, $quality);

                if ($encoded !== null) {
                    $path = $cleanDir.'/'.Str::uuid()->toString().'.webp';
                    $disk->put($path, $encoded);

                    return $path;
                }
            }
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $filename = Str::uuid()->toString().'.'.$ext;
        $storedPath = $file->storeAs($cleanDir, $filename, 'public');

        if ($storedPath === false) {
            throw new InvalidArgumentException('Gagal menyimpan file gambar.');
        }

        return $storedPath;
    }

    public function deleteManagedUpload(?string $path): void
    {
        $clean = trim((string) $path);

        if ($clean === '' || ! str_starts_with($clean, 'uploads/')) {
            return;
        }

        Storage::disk('public')->delete($clean);
    }

    private function canUseGdWebp(): bool
    {
        return function_exists('imagecreatefromstring')
            && function_exists('imagewebp')
            && function_exists('imagescale');
    }

    private function reencodeToWebp(
        string $rawBytes,
        int $width,
        int $height,
        int $maxWidth,
        int $quality
    ): ?string {
        $source = @imagecreatefromstring($rawBytes);

        if ($source === false) {
            return null;
        }

        imagealphablending($source, true);
        imagesavealpha($source, true);

        $target = $source;

        if ($width > $maxWidth && $width > 0 && $height > 0) {
            $scaledHeight = max(1, (int) round(($height * $maxWidth) / $width));
            $resized = imagescale($source, $maxWidth, $scaledHeight, IMG_BICUBIC);

            if ($resized !== false) {
                imagedestroy($source);
                $target = $resized;
                imagealphablending($target, true);
                imagesavealpha($target, true);
            }
        }

        ob_start();
        $ok = imagewebp($target, null, $quality);
        $webpBytes = ob_get_clean();
        imagedestroy($target);

        if (! $ok || ! is_string($webpBytes) || $webpBytes === '') {
            return null;
        }

        return $webpBytes;
    }
}
