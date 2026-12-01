<?php

namespace App\Models\Concerns;

trait ResolvesMediaUrl
{
    /**
     * Resolve a relative asset path, storage upload path, or HTTP URL to a browser-loadable URL.
     */
    protected function resolveMediaUrl(?string $path, ?string $fallbackAsset = null): ?string
    {
        $clean = trim((string) $path);

        if ($clean !== '') {
            if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
                return $clean;
            }

            if (str_starts_with($clean, 'uploads/')) {
                return asset('storage/'.$clean);
            }

            return asset(ltrim($clean, '/'));
        }

        if ($fallbackAsset !== null && $fallbackAsset !== '') {
            return asset(ltrim($fallbackAsset, '/'));
        }

        return null;
    }
}
