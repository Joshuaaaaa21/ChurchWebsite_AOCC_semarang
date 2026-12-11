<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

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
        if (! $file->isValid()) {
            throw new InvalidArgumentException('Upload file gambar gagal diterima server (periksa batas ukuran PHP upload_max_filesize / post_max_size).');
        }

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

        $this->ensureDirectoryWritable($cleanDir);

        if ($this->canUseGdWebp()) {
            $rawBytes = @file_get_contents($realPath);

            if ($rawBytes !== false) {
                $encoded = $this->reencodeToWebp($rawBytes, (int) $imageInfo[0], (int) $imageInfo[1], $maxWidth, $quality);

                if ($encoded !== null) {
                    $path = $cleanDir.'/'.Str::uuid()->toString().'.webp';

                    try {
                        $written = $disk->put($path, $encoded);
                    } catch (Throwable $e) {
                        Log::warning('GD WebP write failed, falling back to direct store.', ['error' => $e->getMessage()]);
                        $written = false;
                    }

                    if ($written === true) {
                        return $path;
                    }
                }
            }
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => 'jpg',
        };

        $filename = Str::uuid()->toString().'.'.$ext;

        try {
            $storedPath = $file->storeAs($cleanDir, $filename, 'public');
        } catch (Throwable $e) {
            Log::error('Failed to store uploaded image on public disk.', [
                'directory' => $cleanDir,
                'error' => $e->getMessage(),
            ]);

            throw new InvalidArgumentException('Gagal menyimpan foto ke folder storage/app/public/'.$cleanDir.'. Pastikan izin folder (chmod 755/775) dapat ditulis di cPanel.');
        }

        if ($storedPath === false) {
            throw new InvalidArgumentException('Gagal menyimpan file gambar ke storage server. Pastikan folder backend/storage/app/public dapat ditulis.');
        }

        return $storedPath;
    }

    public function deleteManagedUpload(?string $path): void
    {
        $clean = trim((string) $path);

        if ($clean === '' || ! str_starts_with($clean, 'uploads/')) {
            return;
        }

        try {
            $disk = Storage::disk('public');

            if ($disk->exists($clean)) {
                $disk->delete($clean);
            }
        } catch (Throwable $e) {
            Log::warning('Failed to delete managed upload file from disk.', [
                'path' => $clean,
                'error' => $e->getMessage(),
            ]);
        }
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

    private function ensureDirectoryWritable(string $cleanDir): void
    {
        try {
            $disk = Storage::disk('public');

            if (! $disk->exists($cleanDir)) {
                $disk->makeDirectory($cleanDir);
            }
        } catch (Throwable $e) {
            Log::warning('Could not pre-create upload directory.', [
                'directory' => $cleanDir,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function canUseGdWebp(): bool
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp') || ! function_exists('imagescale')) {
            return false;
        }

        if (function_exists('gd_info')) {
            $info = gd_info();

            if (isset($info['WebP Support']) && ! $info['WebP Support']) {
                return false;
            }
        }

        return true;
    }

    private function reencodeToWebp(
        string $rawBytes,
        int $width,
        int $height,
        int $maxWidth,
        int $quality
    ): ?string {
        try {
            $source = @imagecreatefromstring($rawBytes);

            if ($source === false) {
                return null;
            }

            // Convert 8-bit palette/indexed PNGs to truecolor so imagewebp() never fails on PHP 8+
            if (function_exists('imageistruecolor') && ! imageistruecolor($source)) {
                if (function_exists('imagepalettetotruecolor')) {
                    @imagepalettetotruecolor($source);
                } else {
                    imagedestroy($source);

                    return null;
                }
            }

            @imagealphablending($source, true);
            @imagesavealpha($source, true);

            $target = $source;

            if ($width > $maxWidth && $width > 0 && $height > 0) {
                $scaledHeight = max(1, (int) round(($height * $maxWidth) / $width));
                $resized = @imagescale($source, $maxWidth, $scaledHeight, IMG_BICUBIC);

                if ($resized !== false) {
                    imagedestroy($source);
                    $target = $resized;
                    @imagealphablending($target, true);
                    @imagesavealpha($target, true);
                }
            }

            ob_start();
            $ok = @imagewebp($target, null, $quality);
            $webpBytes = ob_get_clean();
            imagedestroy($target);

            if (! $ok || ! is_string($webpBytes) || $webpBytes === '') {
                return null;
            }

            return $webpBytes;
        } catch (Throwable $e) {
            if (ob_get_level() > 0) {
                @ob_end_clean();
            }

            Log::warning('WebP re-encoding failed; falling back to original image format.', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
