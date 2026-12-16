<?php

namespace Tests\Feature;

use App\Enums\ContactCategory;
use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use App\Enums\SocialPlatform;
use App\Models\ContactPerson;
use App\Models\Event;
use App\Models\GrowthGroup;
use App\Models\MemberRegistration;
use App\Models\Pastor;
use App\Models\Sermon;
use App\Models\SiteContent;
use App\Models\SocialLink;
use App\Models\User;
use App\Models\WorshipCategory;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admin_index_and_create_views_render_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $routes = [
            route('admin.dashboard'),
            route('admin.site-contents.index'),
            route('admin.pastors.index'),
            route('admin.pastors.create'),
            route('admin.contact-persons.index'),
            route('admin.contact-persons.create'),
            route('admin.social-links.index'),
            route('admin.social-links.create'),
            route('admin.worship-categories.index'),
            route('admin.worship-categories.create'),
            route('admin.worship-contents.index'),
            route('admin.worship-contents.create'),
            route('admin.growth-groups.index'),
            route('admin.growth-groups.create'),
            route('admin.sermons.index'),
            route('admin.sermons.create'),
            route('admin.events.index'),
            route('admin.events.create'),
            route('admin.registrations.index'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_site_content_list_editor_is_human_readable_and_saves_structured_items(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // Index must NOT leak raw JSON syntax like [{"label":
        $this->get(route('admin.site-contents.index'))
            ->assertOk()
            ->assertDontSee('[{"label":', false)
            ->assertSee('6 poin', false);

        $prinsip = SiteContent::query()->where('content_key', 'prinsip_rows')->firstOrFail();
        $this->get(route('admin.site-contents.edit', $prinsip))
            ->assertOk()
            ->assertSee('Daftar Poin (Tanpa Kode)');

        $this->put(route('admin.site-contents.update', $prinsip), [
            'label' => $prinsip->label,
            'items' => [
                ['label' => 'BIBLE', 'text' => 'Firman Tuhan sebagai dasar utama'],
                ['label' => 'LOVE', 'text' => 'Mengasihi Tuhan dan sesama'],
            ],
        ])->assertRedirect(route('admin.site-contents.index'));

        $prinsip->refresh();
        $this->assertCount(2, $prinsip->toKeyTextRows());
        $this->get('/')->assertSee('Firman Tuhan sebagai dasar utama');
    }

    public function test_pastor_supports_use_photo_toggle_and_photo_gallery_selection_without_display_order(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $pastor = Pastor::query()->firstOrFail();

        $this->put(route('admin.pastors.update', $pastor), [
            'name' => 'Pdt. Henoch Edi',
            'role_title' => 'Gembala Sidang',
            'bio' => 'Melayani jemaat AOCC.',
            'photo' => UploadedFile::fake()->image('pastor-new.jpg', 500, 650),
            'use_photo' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.pastors.index'));

        $pastor->refresh();
        $uploadedPath = (string) $pastor->photo_path;
        $this->assertStringStartsWith('uploads/pastors/', $uploadedPath);
        $this->assertTrue($pastor->use_photo);
        $this->assertSame('/media/'.$uploadedPath, $pastor->photoUrl());

        // Turning off use_photo switches public display to placeholder safely
        $this->put(route('admin.pastors.update', $pastor), [
            'name' => 'Pdt. Henoch Edi',
            'role_title' => 'Gembala Sidang',
            'bio' => 'Melayani jemaat AOCC.',
            'use_photo' => '0',
            'is_active' => '1',
        ])->assertRedirect(route('admin.pastors.index'));

        $pastor->refresh();
        $this->assertFalse($pastor->use_photo);
        $this->assertSame('/assets/images/pastors/pastor-placeholder.svg', $pastor->photoUrl());
    }

    public function test_admin_can_manage_merged_ibadah_banner_gallery_whatsapp_and_sessions(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $category = WorshipCategory::query()->where('slug', 'youth')->firstOrFail();
        $this->get(route('admin.worship-categories.edit', $category))->assertOk();

        $this->put(route('admin.worship-categories.update', $category), [
            'name' => $category->name,
            'tagline' => 'Usia 18–30 tahun',
            'description' => 'Ibadah generasi muda AOCC.',
            'hero_image' => UploadedFile::fake()->image('youth-banner.jpg', 900, 500),
            'gallery_files' => [
                UploadedFile::fake()->image('youth-1.jpg', 800, 500),
                UploadedFile::fake()->image('youth-2.jpg', 800, 500),
            ],
            'whatsapp_number' => '081234567890',
            'display_order' => $category->display_order,
            'is_active' => '1',
            'sessions_submitted' => '1',
            'sessions' => [
                ['title' => 'Youth Service Utama', 'day' => 'Sabtu', 'time' => '17:30', 'room' => 'Aula Pemuda'],
                ['title' => 'Youth Prayer Night', 'day' => 'Jumat', 'time' => '19:00', 'room' => 'Ruang Doa'],
            ],
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category->refresh();
        $bannerPath = (string) $category->hero_image_path;
        $this->assertStringStartsWith('uploads/worship/', $bannerPath);
        $this->assertCount(2, $category->gallery_images ?? []);
        $this->assertSame('https://wa.me/6281234567890', $category->resolvedWhatsappUrl());
        $this->assertCount(2, $category->contents()->get());

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $youthConfig = $homeResponse->viewData('siteConfig')['services']['youth'];
        $this->assertSame('/media/'.$bannerPath, $youthConfig['heroImage']);
        $this->assertCount(3, $youthConfig['gallery']); // banner + 2 gallery photos
        $this->assertSame('https://wa.me/6281234567890', $youthConfig['whatsappUrl']);
        $this->assertCount(2, $youthConfig['sessions']);
        $this->assertSame('Youth Service Utama', $youthConfig['sessions'][0]['name']);

        // Reorder and delete one gallery photo + remove banner
        $gallery = $category->gallery_images;
        $this->put(route('admin.worship-categories.update', $category), [
            'name' => $category->name,
            'tagline' => 'Usia 18–30 tahun',
            'remove_hero_image' => '1',
            'gallery_order_submitted' => '1',
            'gallery_order' => [$gallery[1], $gallery[0]],
            'gallery_remove' => [$gallery[0]],
            'whatsapp_number' => '081234567890',
            'display_order' => $category->display_order,
            'is_active' => '1',
            'sessions_submitted' => '1',
            'sessions' => [
                ['title' => 'Youth Service Utama', 'day' => 'Sabtu', 'time' => '17:30', 'room' => 'Aula Pemuda'],
            ],
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category->refresh();
        $this->assertNull($category->hero_image_path);
        Storage::disk('public')->assertMissing($bannerPath);
        Storage::disk('public')->assertMissing($gallery[0]);
        $this->assertSame([$gallery[1]], $category->gallery_images);
    }

    public function test_admin_can_manage_komsel_events_with_synchronized_galleries_sermons_contacts_and_socials(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // GrowthGroup with WhatsApp & gallery
        $this->post(route('admin.growth-groups.store'), [
            'name' => 'Mahasiswa Semarang',
            'tagline' => 'Komunitas Kampus',
            'schedule_label' => 'Rabu · 19.00',
            'description' => 'Kelompok bertumbuh mahasiswa.',
            'whatsapp_number' => '082226604645',
            'gallery_files' => [
                UploadedFile::fake()->image('komsel-1.jpg', 800, 500),
                UploadedFile::fake()->image('komsel-2.jpg', 800, 500),
            ],
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.growth-groups.index'));

        $group = GrowthGroup::query()->where('name', 'Mahasiswa Semarang')->firstOrFail();
        $this->assertSame('https://wa.me/6282226604645', $group->resolvedWhatsappUrl());
        $this->assertCount(2, $group->gallery_images ?? []);

        // Event with synchronized thumbnail + gallery + select/delete
        $this->post(route('admin.events.store'), [
            'title' => 'Retreat Pemuda 2026',
            'short_description' => 'Retreat tahunan generasi muda.',
            'description' => 'Detail lengkap retreat pemuda AOCC Semarang.',
            'venue_name' => 'Bandungan',
            'address' => 'Semarang, Jawa Tengah',
            'starts_at' => '2026-12-20 08:00',
            'external_url' => '#pendaftaran',
            'thumbnail' => UploadedFile::fake()->image('retreat-thumb.jpg', 800, 500),
            'gallery_files' => [
                UploadedFile::fake()->image('retreat-extra.jpg', 800, 500),
            ],
            'is_published' => '1',
        ])->assertRedirect(route('admin.events.index'));

        $event = Event::query()->where('title', 'Retreat Pemuda 2026')->firstOrFail();
        $this->assertCount(2, $event->galleryImageUrls());
        $this->assertSame($event->thumbnailUrl(), $event->galleryImageUrls()[0]);

        // Switch primary thumbnail to second gallery photo & delete old first photo
        $oldThumb = (string) $event->thumbnail_path;
        $secondPhoto = $event->gallery_images[1];

        $this->put(route('admin.events.update', $event), [
            'title' => 'Retreat Pemuda 2026',
            'slug' => $event->slug,
            'short_description' => 'Retreat tahunan generasi muda.',
            'description' => 'Detail lengkap retreat pemuda AOCC Semarang.',
            'venue_name' => 'Bandungan',
            'address' => 'Semarang, Jawa Tengah',
            'starts_at' => '2026-12-20 08:00',
            'external_url' => '#pendaftaran',
            'gallery_order_submitted' => '1',
            'gallery_order' => [$oldThumb, $secondPhoto],
            'gallery_remove' => [$oldThumb],
            'selected_thumbnail' => $secondPhoto,
            'is_published' => '1',
        ])->assertRedirect(route('admin.events.index'));

        $event->refresh();
        $this->assertSame($secondPhoto, $event->thumbnail_path);
        Storage::disk('public')->assertMissing($oldThumb);
        $this->assertSame(['/media/'.$secondPhoto], $event->galleryImageUrls());

        // Sermon rejects non-YouTube URL, extracts YouTube thumbnail automatically
        $this->post(route('admin.sermons.store'), [
            'title' => 'Sermon Invalid',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-08-10',
            'youtube_url' => 'https://evil.example/watch?v=dQw4w9WgXcQ',
            'display_order' => 10,
            'is_published' => '1',
        ])->assertSessionHasErrors('youtube_url');

        $this->post(route('admin.sermons.store'), [
            'title' => 'Kasih yang Memulihkan',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-08-10',
            'sermon_time' => '09:00',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'summary' => 'Ringkasan khotbah.',
            'display_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.sermons.index'));

        $sermon = Sermon::query()->where('title', 'Kasih yang Memulihkan')->firstOrFail();
        $this->assertSame('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $sermon->thumbnailUrl());

        // ContactPerson & SocialLink CRUD
        $this->post(route('admin.contact-persons.store'), [
            'name' => 'Sekretariat Pemuda',
            'role_label' => 'Youth Admin',
            'whatsapp_number' => '082226604645',
            'category' => ContactCategory::Service->value,
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.contact-persons.index'));
        $contact = ContactPerson::query()->where('name', 'Sekretariat Pemuda')->firstOrFail();
        $this->delete(route('admin.contact-persons.destroy', $contact))->assertRedirect(route('admin.contact-persons.index'));

        $this->post(route('admin.social-links.store'), [
            'platform' => SocialPlatform::Instagram->value,
            'label' => 'aocc_youth_new',
            'handle' => 'aocc_youth_new',
            'url' => 'https://www.instagram.com/aocc_youth_new',
            'display_order' => 6,
            'is_active' => '1',
        ])->assertRedirect(route('admin.social-links.index'));
        $social = SocialLink::query()->where('label', 'aocc_youth_new')->firstOrFail();
        $this->delete(route('admin.social-links.destroy', $social))->assertRedirect(route('admin.social-links.index'));
    }

    public function test_admin_can_view_update_status_and_resend_member_registration_email(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['is_active' => true]);
        $registration = MemberRegistration::factory()->create([
            'status' => RegistrationStatus::Unread,
            'email_delivery_status' => EmailDeliveryStatus::Failed,
            'email_error' => 'Temporary SMTP error',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.registrations.show', $registration))->assertOk();
        $registration->refresh();
        $this->assertSame(RegistrationStatus::Read, $registration->status);
        $this->assertSame($admin->id, $registration->read_by);

        $this->patch(route('admin.registrations.status', $registration), [
            'status' => RegistrationStatus::Archived->value,
        ])->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertSame(RegistrationStatus::Archived, $registration->fresh()?->status);

        $this->get(route('admin.registrations.index', ['status' => RegistrationStatus::Archived->value]))
            ->assertOk()
            ->assertSee($registration->fullName());

        $this->post(route('admin.registrations.resend', $registration))
            ->assertRedirect(route('admin.registrations.show', $registration));
        $registration->refresh();
        $this->assertSame(EmailDeliveryStatus::Sent, $registration->email_delivery_status);
        $this->assertSame(1, $registration->email_retry_count);
    }

    public function test_sub_text_hero_label_and_dynamic_update_work_cleanly_in_admin_and_landing_page(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $heroSubtitle = SiteContent::query()->where('content_key', 'hero_subtitle')->firstOrFail();
        $this->assertSame('Sub Text Hero', $heroSubtitle->label);

        $this->get(route('admin.site-contents.index'))
            ->assertOk()
            ->assertSee('Sub Text Hero')
            ->assertSee('css/admin.css?v=', false);

        $newSubtitle = 'Rumah rohani untuk bertumbuh bersama Kristus setiap minggu.';
        $this->put(route('admin.site-contents.update', $heroSubtitle), [
            'label' => 'Sub Text Hero',
            'content_value' => $newSubtitle,
        ])->assertRedirect(route('admin.site-contents.index'));

        $this->get('/')
            ->assertOk()
            ->assertSee($newSubtitle)
            ->assertSee('aoccIntroStage', false)
            ->assertSee('data-cms-key="hero_subtitle"', false);
    }

    public function test_admin_can_trigger_database_migration_from_dashboard_and_guests_are_blocked(): void
    {
        $this->post(route('admin.system.migrate'))
            ->assertRedirect(route('admin.login'));

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Status Database &amp; Sistem', false)
            ->assertSee('Masuk ke Dashboard Admin');

        $this->get(route('assets.serve', ['path' => 'css/admin.css']))->assertOk();
        $this->get(route('assets.serve', ['path' => 'js/notion-editor.js']))->assertOk();
        $this->get('/app-assets/css/secret.css')->assertNotFound();

        $this->post(route('admin.system.migrate'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status');
    }

    public function test_admin_accepts_uploads_up_to_5mb_and_can_select_primary_and_delete_gallery_photos(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // Oversized (> 5 MB) is rejected cleanly
        $this->post(route('admin.worship-categories.store'), [
            'name' => 'Test Oversize',
            'display_order' => 9,
            'hero_image' => UploadedFile::fake()->image('huge.jpg', 400, 300)->size(5500),
            'is_active' => '1',
        ])->assertSessionHasErrors('hero_image');

        // 2.5 MB image is accepted cleanly under the new 5 MB limit
        $this->post(route('admin.worship-categories.store'), [
            'name' => 'Ibadah Galeri 5MB',
            'display_order' => 10,
            'gallery_files' => [
                UploadedFile::fake()->image('gal-a.jpg', 400, 300)->size(2500),
                UploadedFile::fake()->image('gal-b.jpg', 400, 300)->size(1800),
            ],
            'is_active' => '1',
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category = WorshipCategory::query()->where('name', 'Ibadah Galeri 5MB')->firstOrFail();
        $gallery = $category->gallery_images ?? [];
        $this->assertCount(2, $gallery);
        Storage::disk('public')->assertExists($gallery[0]);
        Storage::disk('public')->assertExists($gallery[1]);

        // Select second photo as primary banner and delete the first photo from DB and disk
        $this->put(route('admin.worship-categories.update', $category), [
            'name' => 'Ibadah Galeri 5MB',
            'display_order' => 10,
            'gallery_order_submitted' => '1',
            'gallery_order' => $gallery,
            'gallery_remove' => [$gallery[0]],
            'selected_hero_image' => $gallery[1],
            'is_active' => '1',
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category->refresh();
        $this->assertSame($gallery[1], $category->hero_image_path);
        $this->assertSame([$gallery[1]], $category->gallery_images);
        Storage::disk('public')->assertMissing($gallery[0]);
        Storage::disk('public')->assertExists($gallery[1]);
    }

    public function test_sermon_notion_rich_text_saves_sanitized_html_without_raw_markdown_symbols(): void
    {
        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        $this->post(route('admin.sermons.store'), [
            'title' => 'Firman Berkuasa Mengubahkan Hidup Kita Semua Setiap Hari',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-12-06',
            'sermon_time' => '17:00',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'summary' => "## Poin Utama\n**Kasih Kristus** memulihkan kita.\n\n| Firman-Mu itu pelita bagi kakiku.",
            'display_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.sermons.index'));

        $sermon = Sermon::query()->where('title', 'Firman Berkuasa Mengubahkan Hidup Kita Semua Setiap Hari')->firstOrFail();
        $this->assertStringContainsString('<h2>Poin Utama</h2>', (string) $sermon->summary);
        $this->assertStringContainsString('<strong>Kasih Kristus</strong>', (string) $sermon->summary);
        $this->assertStringContainsString('<blockquote><p>Firman-Mu itu pelita bagi kakiku.</p></blockquote>', (string) $sermon->summary);
        $this->assertStringNotContainsString('##', (string) $sermon->summary);
        $this->assertStringNotContainsString('**', (string) $sermon->summary);
    }
}
