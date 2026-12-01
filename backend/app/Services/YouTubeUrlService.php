<?php

namespace App\Services;

class YouTubeUrlService
{
    private const ALLOWED_HOSTS = [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtu.be',
    ];

    public function isValidYouTubeUrl(string $url): bool
    {
        $parsed = parse_url(trim($url));

        if (! is_array($parsed)) {
            return false;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        return in_array($host, self::ALLOWED_HOSTS, true);
    }

    public function extractVideoId(string $url): ?string
    {
        if (! $this->isValidYouTubeUrl($url)) {
            return null;
        }

        $parsed = parse_url(trim($url));

        if (! is_array($parsed)) {
            return null;
        }

        $host = strtolower((string) ($parsed['host'] ?? ''));
        $path = trim((string) ($parsed['path'] ?? ''), '/');
        $candidate = null;

        if ($host === 'youtu.be') {
            $segments = explode('/', $path);
            $candidate = $segments[0] ?? null;
        } else {
            parse_str((string) ($parsed['query'] ?? ''), $query);

            if (is_string($query['v'] ?? null)) {
                $candidate = $query['v'];
            } else {
                $segments = explode('/', $path);

                if (in_array($segments[0] ?? '', ['embed', 'live', 'shorts', 'v'], true)) {
                    $candidate = $segments[1] ?? null;
                }
            }
        }

        if (is_string($candidate) && preg_match('/^[A-Za-z0-9_-]{11}$/', $candidate)) {
            return $candidate;
        }

        return null;
    }

    public function embedUrl(?string $videoId): ?string
    {
        if (! is_string($videoId) || ! preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
            return null;
        }

        return 'https://www.youtube-nocookie.com/embed/'.$videoId.'?rel=0';
    }
}
