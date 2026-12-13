<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Sermon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
        $response->assertSee('sermonMonthFilter', false);
        $response->assertSee('sermonYearFilter', false);
        $response->assertSee('sermonSliderTools', false);
        $response->assertSee('aoccIntroStage', false);
        $response->assertSee('aoccIntroSkipBtn', false);
        $response->assertSee('heroTitleGlow', false);
        $response->assertDontSee('heroInkSpark', false);
        $response->assertSee('data-cms-key="hero_subtitle"', false);
        $response->assertSee('css/aocc.css?v=', false);
        $response->assertSee('js/aocc.js?v=', false);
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
        $response->assertDontSee('aoccIntroStage', false);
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
        $this->assertSame(2026, $matched['year']);
        $this->assertSame(11, $matched['month']);
    }

    public function test_stateless_sermon_and_event_feeds_filter_and_return_only_published_records(): void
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

        $sermonsResponse = $this->getJson('/sermons?month=11&year=2026');
        $sermonsResponse->assertOk();
        $sermonsResponse->assertJsonMissing(['title' => 'Draf Khotbah Tertutup']);
        $sermonsResponse->assertJsonFragment(['title' => 'Hidup yang Berpusat pada Kasih']);
        $sermonsResponse->assertJsonMissing(['title' => 'Rumah yang Dibangun di Atas Batu']);

        $eventsResponse = $this->getJson('/events');
        $eventsResponse->assertOk();
        $eventsResponse->assertJsonMissing(['title' => 'Acara Draf Internal']);
        $eventsResponse->assertJsonFragment(['title' => 'Pendalaman Alkitab']);
    }

    public function test_media_fallback_route_serves_uploaded_files_and_blocks_traversal(): void
    {
        Storage::fake('public');

        $stored = UploadedFile::fake()->image('banner.jpg', 400, 200)->storeAs('uploads/worship', 'test-banner.jpg', 'public');
        $this->assertSame('uploads/worship/test-banner.jpg', $stored);

        $this->get('/media/uploads/worship/test-banner.jpg')->assertOk();
        $this->get('/media/uploads/../.env')->assertNotFound();
    }

    public function test_public_sermon_view_and_like_endpoints_track_counts_and_block_drafts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $published = Sermon::query()->where('is_published', true)->firstOrFail();
        $draft = Sermon::factory()->create(['is_published' => false]);

        $this->postJson(route('sermons.view', $published))
            ->assertOk()
            ->assertJson(['id' => $published->id, 'viewsCount' => 1]);

        $this->postJson(route('sermons.like', $published), ['action' => 'like'])
            ->assertOk()
            ->assertJson(['id' => $published->id, 'liked' => true, 'likesCount' => 1]);

        $this->postJson(route('sermons.like', $published), ['action' => 'unlike'])
            ->assertOk()
            ->assertJson(['id' => $published->id, 'liked' => false, 'likesCount' => 0]);

        // Unliking again stays clamped at 0
        $this->postJson(route('sermons.like', $published), ['action' => 'unlike'])
            ->assertOk()
            ->assertJson(['id' => $published->id, 'liked' => false, 'likesCount' => 0]);

        $this->postJson(route('sermons.view', $draft))->assertNotFound();
        $this->postJson(route('sermons.like', $draft), ['action' => 'like'])->assertNotFound();
    }
}
