<?php

namespace App\Models\Concerns;

trait ResolvesMediaUrl
{
    /**
     * Resolve a relative asset path, storage upload path, or HTTP URL to a domain-agnostic browser URL.
     */
    protected function resolveMediaUrl(?string $path, ?string $fallbackAsset = null): ?string
    {
        $clean = trim((string) $path);

        if ($clean !== '') {
            if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
                return $clean;
            }

            if (str_starts_with($clean, 'uploads/')) {
                return '/media/'.$clean;
            }

            return '/'.ltrim($clean, '/');
        }

        if ($fallbackAsset !== null && $fallbackAsset !== '') {
            return '/'.ltrim($fallbackAsset, '/');
        }

        return null;
    }

    /**
     * Convert an array of stored media paths into unique, browser-loadable URLs.
     *
     * @param  array<int, mixed>|null  $items
     * @return list<string>
     */
    protected function resolveGalleryUrls(?array $items, ?string $primaryPath = null): array
    {
        $rawList = [];

        if (is_string($primaryPath) && trim($primaryPath) !== '') {
            $rawList[] = trim($primaryPath);
        }

        if (is_array($items)) {
            foreach ($items as $item) {
                if (is_string($item) && trim($item) !== '') {
                    $rawList[] = trim($item);
                }
            }
        }

        $resolved = [];

        foreach (array_values(array_unique($rawList)) as $entry) {
            $url = $this->resolveMediaUrl($entry);

            if ($url !== null) {
                $resolved[] = $url;
            }
        }

        return $resolved;
    }

    /**
     * Format a raw WhatsApp phone number into a wa.me URL.
     */
    protected function buildWhatsappUrl(?string $rawNumber): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $rawNumber) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return 'https://wa.me/'.$digits;
    }
}
