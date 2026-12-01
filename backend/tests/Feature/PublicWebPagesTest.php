<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Sermon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_seeded_figma_content_without_exposing_admin_links(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Welcome Home');
        $response->assertSee('Pdt. Henoch Edi');
        $response->assertSee('082226604645');
        $response->assertSee('gbtngesrep@gmail.com');
        $response->assertSee('hosannaministry');
        $response->assertSee('Pendalaman Alkitab');
        $response->assertDontSee('/admin', false);
        $response->assertDontSee('admin/login', false);
    }

    public function test_artikel_page_and_legacy_redirect_work_without_exposing_admin_links(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/artikel');
        $response->assertOk();
        $response->assertSee('Informasi AOCC');
        $response->assertSee('BIBLE');
        $response->assertDontSee('/admin', false);
        $response->assertDontSee('admin/login', false);

        $this->get('/artikel.html')->assertRedirect('/artikel');
    }

    public function test_sermon_with_youtube_video_url_loads_youtube_thumbnail_on_landing_page(): void
    {
        $this->seed(DatabaseSeeder::class);

        $sermon = Sermon::query()->firstOrFail();
        $sermon->update([
            'youtube_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'youtube_video_id' => 'dQw4w9WgXcQ',
        ]);

        $response = $this->get('/');
        $response->assertOk();

        $sermonsConfig = $response->viewData('siteConfig')['sermons'];
        $matched = collect($sermonsConfig)->firstWhere('id', $sermon->id);

        $this->assertNotNull($matched);
        $this->assertSame('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $matched['thumbnail']);
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0', $matched['embedUrl']);
        $this->assertSame('https://www.youtube.com/watch?v=dQw4w9WgXcQ', $matched['youtubeUrl']);
    }

    public function test_stateless_sermon_and_event_feeds_return_only_published_records(): void
    {
        $this->seed(DatabaseSeeder::class);

        Sermon::factory()->create([
            'title' => 'Draf Khotbah Tertutup',
            'is_published' => false,
        ]);

        Event::factory()->create([
            'title' => 'Acara Draf Internal',
            'is_published' => false,
        ]);

        $sermonsResponse = $this->getJson('/sermons');
        $sermonsResponse->assertOk();
        $sermonsResponse->assertJsonMissing(['title' => 'Draf Khotbah Tertutup']);
        $sermonsResponse->assertJsonFragment(['title' => 'Hidup yang Berpusat pada Kasih']);

        $eventsResponse = $this->getJson('/events');
        $eventsResponse->assertOk();
        $eventsResponse->assertJsonMissing(['title' => 'Acara Draf Internal']);
        $eventsResponse->assertJsonFragment(['title' => 'Pendalaman Alkitab']);
    }
}
