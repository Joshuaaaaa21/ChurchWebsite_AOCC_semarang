<?php

namespace Tests\Unit;

use App\Services\YouTubeUrlService;
use PHPUnit\Framework\TestCase;

class YouTubeUrlServiceTest extends TestCase
{
    public function test_it_extracts_video_ids_from_valid_youtube_urls(): void
    {
        $service = new YouTubeUrlService;

        $this->assertSame('dQw4w9WgXcQ', $service->extractVideoId('https://www.youtube.com/watch?v=dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $service->extractVideoId('https://youtu.be/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $service->extractVideoId('https://www.youtube.com/live/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $service->extractVideoId('https://www.youtube.com/shorts/dQw4w9WgXcQ'));
        $this->assertSame('dQw4w9WgXcQ', $service->extractVideoId('https://www.youtube.com/embed/dQw4w9WgXcQ'));
    }

    public function test_it_accepts_youtube_channel_urls_without_video_id(): void
    {
        $service = new YouTubeUrlService;

        $this->assertTrue($service->isValidYouTubeUrl('https://www.youtube.com/@AOCCSemarang'));
        $this->assertNull($service->extractVideoId('https://www.youtube.com/@AOCCSemarang'));
    }

    public function test_it_rejects_non_youtube_urls_and_builds_nocookie_embed_url(): void
    {
        $service = new YouTubeUrlService;

        $this->assertFalse($service->isValidYouTubeUrl('https://evil.example/watch?v=dQw4w9WgXcQ'));
        $this->assertFalse($service->isValidYouTubeUrl('javascript:alert(1)'));
        $this->assertNull($service->extractVideoId('https://evil.example/watch?v=dQw4w9WgXcQ'));

        $this->assertSame(
            'https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0',
            $service->embedUrl('dQw4w9WgXcQ')
        );
        $this->assertNull($service->embedUrl('invalid'));
    }
}
