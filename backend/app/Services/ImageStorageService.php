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

    /**
     * Synchronize a photo gallery: reorder existing trusted paths, delete removed uploads, and append new uploads.
     *
     * @param  array<int, mixed>  $existingPaths
     * @param  array<int, mixed>  $orderedExisting
     * @param  array<int, mixed>  $removePaths
     * @param  array<int, mixed>  $uploadedFiles
     * @return list<string>
     */
    public function syncGallery(
        array $existingPaths,
        array $orderedExisting,
        array $removePaths,
        array $uploadedFiles,
        string $directory,
        bool $hasOrderField = false
    ): array {
        $trusted = array_values(array_unique(array_filter(
            array_map(static fn (mixed $v): string => trim((string) $v), $existingPaths),
            static fn (string $v): bool => $v !== ''
        )));

        $toRemove = array_values(array_unique(array_filter(
            array_map(static fn (mixed $v): string => trim((string) $v), $removePaths),
            static fn (string $v): bool => $v !== ''
        )));

        $baseOrder = $hasOrderField
            ? array_values(array_filter(
                array_map(static fn (mixed $v): string => trim((string) $v), $orderedExisting),
                static fn (string $v): bool => in_array($v, $trusted, true)
            ))
            : $trusted;

        $kept = [];

        foreach ($baseOrder as $path) {
            if (in_array($path, $toRemove, true)) {
                $this->deleteManagedUpload($path);

                continue;
            }

            if (! in_array($path, $kept, true)) {
                $kept[] = $path;
            }
        }

        // Delete any trusted existing path explicitly marked for removal even if omitted from order list
        foreach ($trusted as $path) {
            if (in_array($path, $toRemove, true)) {
                $this->deleteManagedUpload($path);
            }
        }

        foreach ($uploadedFiles as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $kept[] = $this->storeOptimizedUpload($file, $directory);
            }
        }

        return array_values(array_unique($kept));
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
