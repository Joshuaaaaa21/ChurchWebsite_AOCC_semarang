<?php

namespace Tests\Feature;

use App\Enums\ContactCategory;
use App\Enums\EmailDeliveryStatus;
use App\Enums\RegistrationStatus;
use App\Enums\SocialPlatform;
use App\Enums\WorshipSectionType;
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
use App\Models\WorshipContent;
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

    public function test_admin_can_manage_site_contents_pastors_contacts_and_social_links(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // SiteContent edit + update + cache refresh
        $heroSubtitle = SiteContent::query()->where('content_key', 'hero_subtitle')->firstOrFail();
        $this->get(route('admin.site-contents.edit', $heroSubtitle))->assertOk();
        $this->put(route('admin.site-contents.update', $heroSubtitle), [
            'label' => $heroSubtitle->label,
            'content_value' => 'Subjudul Hero Terbaru dari Admin CMS',
            'display_order' => 2,
        ])->assertRedirect(route('admin.site-contents.index'));
        $this->get('/')->assertSee('Subjudul Hero Terbaru dari Admin CMS');

        // Pastor store, edit, update, destroy
        $this->post(route('admin.pastors.store'), [
            'name' => 'Pdt. Baru Test',
            'role_title' => 'Pendeta Muda',
            'bio' => 'Melayani generasi muda.',
            'photo' => UploadedFile::fake()->image('pastor.jpg', 600, 600),
            'display_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.pastors.index'));

        $pastor = Pastor::query()->where('name', 'Pdt. Baru Test')->firstOrFail();
        $this->get(route('admin.pastors.edit', $pastor))->assertOk();
        $this->put(route('admin.pastors.update', $pastor), [
            'name' => 'Pdt. Baru Updated',
            'role_title' => 'Pendeta Senior',
            'bio' => 'Bio terbaru.',
            'display_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.pastors.index'));
        $this->assertDatabaseHas('pastors', ['id' => $pastor->id, 'name' => 'Pdt. Baru Updated']);
        $this->delete(route('admin.pastors.destroy', $pastor))->assertRedirect(route('admin.pastors.index'));
        $this->assertDatabaseMissing('pastors', ['id' => $pastor->id]);

        // ContactPerson store, edit, update, destroy
        $this->post(route('admin.contact-persons.store'), [
            'name' => 'Sekretariat Pemuda',
            'role_label' => 'Youth Admin',
            'whatsapp_number' => '082226604645',
            'category' => ContactCategory::Service->value,
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.contact-persons.index'));
        $contact = ContactPerson::query()->where('name', 'Sekretariat Pemuda')->firstOrFail();
        $this->get(route('admin.contact-persons.edit', $contact))->assertOk();
        $this->put(route('admin.contact-persons.update', $contact), [
            'name' => 'Sekretariat Pemuda Updated',
            'role_label' => 'Koordinator Pemuda',
            'whatsapp_number' => '082226604645',
            'category' => ContactCategory::Service->value,
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.contact-persons.index'));
        $this->delete(route('admin.contact-persons.destroy', $contact))->assertRedirect(route('admin.contact-persons.index'));
        $this->assertDatabaseMissing('contact_persons', ['id' => $contact->id]);

        // SocialLink store, edit, update, destroy
        $this->post(route('admin.social-links.store'), [
            'platform' => SocialPlatform::Instagram->value,
            'label' => 'aocc_youth_new',
            'handle' => 'aocc_youth_new',
            'url' => 'https://www.instagram.com/aocc_youth_new',
            'display_order' => 6,
            'is_active' => '1',
        ])->assertRedirect(route('admin.social-links.index'));
        $social = SocialLink::query()->where('label', 'aocc_youth_new')->firstOrFail();
        $this->get(route('admin.social-links.edit', $social))->assertOk();
        $this->put(route('admin.social-links.update', $social), [
            'platform' => SocialPlatform::Instagram->value,
            'label' => 'aocc_youth_v2',
            'handle' => 'aocc_youth_v2',
            'url' => 'https://www.instagram.com/aocc_youth_v2',
            'display_order' => 6,
            'is_active' => '1',
        ])->assertRedirect(route('admin.social-links.index'));
        $this->delete(route('admin.social-links.destroy', $social))->assertRedirect(route('admin.social-links.index'));
        $this->assertDatabaseMissing('social_links', ['id' => $social->id]);
    }

    public function test_admin_can_manage_sermons_with_youtube_auto_thumbnail_and_events(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // Reject non-YouTube URL
        $this->post(route('admin.sermons.store'), [
            'title' => 'Sermon Invalid',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-11-29',
            'youtube_url' => 'https://evil.example/watch?v=dQw4w9WgXcQ',
            'display_order' => 10,
            'is_published' => '1',
        ])->assertSessionHasErrors('youtube_url');

        // Store valid YouTube sermon (no custom upload -> uses YouTube thumbnail automatically)
        $this->post(route('admin.sermons.store'), [
            'title' => 'Kasih yang Memulihkan',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-11-29',
            'sermon_time' => '09:00',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'summary' => 'Ringkasan khotbah.',
            'display_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.sermons.index'));

        $sermon = Sermon::query()->where('title', 'Kasih yang Memulihkan')->firstOrFail();
        $this->assertSame('dQw4w9WgXcQ', $sermon->youtube_video_id);
        $this->assertSame('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $sermon->thumbnailUrl());

        // Upload custom thumbnail overrides YouTube thumbnail; checking remove_thumbnail restores YouTube thumbnail
        $this->put(route('admin.sermons.update', $sermon), [
            'title' => 'Kasih yang Memulihkan',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-11-29',
            'sermon_time' => '09:00',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'thumbnail' => UploadedFile::fake()->image('custom-sermon.jpg', 800, 450),
            'summary' => 'Ringkasan khotbah.',
            'display_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.sermons.index'));

        $sermon->refresh();
        $customPath = (string) $sermon->thumbnail_path;
        $this->assertTrue($sermon->hasCustomUploadedThumbnail());
        Storage::disk('public')->assertExists($customPath);

        $this->put(route('admin.sermons.update', $sermon), [
            'title' => 'Kasih yang Memulihkan',
            'speaker_name' => 'Pdt. Henoch Edi',
            'sermon_date' => '2026-11-29',
            'sermon_time' => '09:00',
            'youtube_url' => 'https://youtu.be/dQw4w9WgXcQ',
            'remove_thumbnail' => '1',
            'summary' => 'Ringkasan khotbah.',
            'display_order' => 1,
            'is_published' => '1',
        ])->assertRedirect(route('admin.sermons.index'));

        $sermon->refresh();
        $this->assertNull($sermon->thumbnail_path);
        Storage::disk('public')->assertMissing($customPath);
        $this->assertSame('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', $sermon->thumbnailUrl());

        $this->delete(route('admin.sermons.destroy', $sermon))->assertRedirect(route('admin.sermons.index'));
        $this->assertDatabaseMissing('sermons', ['id' => $sermon->id]);

        // Event store, edit, update, destroy
        $this->post(route('admin.events.store'), [
            'title' => 'Doa Puasa Gereja',
            'short_description' => 'Pertemuan doa bersama jemaat.',
            'description' => 'Detail lengkap doa puasa.',
            'venue_name' => 'Ruang Utama',
            'address' => 'Jl. Prof. Soedarto No. 50',
            'starts_at' => '2026-12-20 18:00',
            'external_url' => '#pendaftaran',
            'thumbnail' => UploadedFile::fake()->image('event.jpg', 800, 500),
            'is_published' => '1',
        ])->assertRedirect(route('admin.events.index'));

        $event = Event::query()->where('title', 'Doa Puasa Gereja')->firstOrFail();
        $this->get(route('admin.events.edit', $event))->assertOk();
        $this->put(route('admin.events.update', $event), [
            'title' => 'Doa Puasa Gereja Updated',
            'slug' => $event->slug,
            'short_description' => 'Pertemuan doa diperbarui.',
            'description' => 'Detail lengkap doa puasa terbaru.',
            'venue_name' => 'Ruang Utama',
            'address' => 'Jl. Prof. Soedarto No. 50',
            'starts_at' => '2026-12-20 18:30',
            'external_url' => '#pendaftaran',
            'is_published' => '1',
        ])->assertRedirect(route('admin.events.index'));
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_admin_can_manage_worship_categories_contents_and_growth_groups(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->create(['is_active' => true]);
        $this->actingAs($admin);

        // WorshipCategory upload banner + remove banner
        $category = WorshipCategory::query()->where('slug', 'youth')->firstOrFail();
        $this->get(route('admin.worship-categories.edit', $category))->assertOk();
        $this->put(route('admin.worship-categories.update', $category), [
            'name' => $category->name,
            'slug' => $category->slug,
            'tagline' => $category->tagline,
            'description' => $category->description,
            'schedule_label' => $category->schedule_label,
            'hero_image' => UploadedFile::fake()->image('youth-banner.jpg', 1200, 675),
            'display_order' => $category->display_order,
            'is_active' => '1',
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category->refresh();
        $uploadedPath = (string) $category->hero_image_path;
        $this->assertStringStartsWith('uploads/worship/', $uploadedPath);
        Storage::disk('public')->assertExists($uploadedPath);

        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee(basename($uploadedPath), false);
        $this->assertSame(
            asset('storage/'.$uploadedPath),
            $homeResponse->viewData('siteConfig')['services']['youth']['heroImage']
        );

        $this->put(route('admin.worship-categories.update', $category), [
            'name' => $category->name,
            'slug' => $category->slug,
            'tagline' => $category->tagline,
            'description' => $category->description,
            'schedule_label' => $category->schedule_label,
            'remove_hero_image' => '1',
            'display_order' => $category->display_order,
            'is_active' => '1',
        ])->assertRedirect(route('admin.worship-categories.index'));

        $category->refresh();
        $this->assertNull($category->hero_image_path);
        Storage::disk('public')->assertMissing($uploadedPath);

        // WorshipContent CRUD + category filter
        $this->post(route('admin.worship-contents.store'), [
            'worship_category_id' => $category->id,
            'section_type' => WorshipSectionType::Schedule->value,
            'title' => 'Ibadah Youth Spesial',
            'subtitle' => 'Sabtu · 18:00',
            'body' => 'Aula Utama',
            'display_order' => 2,
            'is_active' => '1',
        ])->assertRedirect(route('admin.worship-contents.index'));
        $worshipContent = WorshipContent::query()->where('title', 'Ibadah Youth Spesial')->firstOrFail();
        $this->get(route('admin.worship-contents.index', ['category_id' => $category->id]))
            ->assertOk()
            ->assertSee('Ibadah Youth Spesial');
        $this->get(route('admin.worship-contents.edit', $worshipContent))->assertOk();
        $this->delete(route('admin.worship-contents.destroy', $worshipContent))->assertRedirect(route('admin.worship-contents.index'));

        // GrowthGroup store + photo replacement cleans stale gallery path + destroy
        $this->post(route('admin.growth-groups.store'), [
            'slug' => 'mahasiswa',
            'name' => 'Mahasiswa',
            'tagline' => 'Komunitas Kampus',
            'schedule_label' => 'Rabu · 19.00',
            'description' => 'Kelompok bertumbuh mahasiswa Semarang.',
            'photo' => UploadedFile::fake()->image('komsel-1.jpg', 900, 600),
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.growth-groups.index'));

        $group = GrowthGroup::query()->where('slug', 'mahasiswa')->firstOrFail();
        $firstPhoto = (string) $group->photo_path;
        Storage::disk('public')->assertExists($firstPhoto);

        $this->put(route('admin.growth-groups.update', $group), [
            'slug' => 'mahasiswa',
            'name' => 'Mahasiswa Semarang',
            'tagline' => 'Komunitas Kampus',
            'schedule_label' => 'Rabu · 19.00',
            'description' => 'Kelompok bertumbuh mahasiswa Semarang.',
            'photo' => UploadedFile::fake()->image('komsel-2.jpg', 900, 600),
            'display_order' => 4,
            'is_active' => '1',
        ])->assertRedirect(route('admin.growth-groups.index'));

        $group->refresh();
        Storage::disk('public')->assertMissing($firstPhoto);
        Storage::disk('public')->assertExists((string) $group->photo_path);
        $this->assertNotContains($firstPhoto, $group->gallery_images ?? []);

        $this->delete(route('admin.growth-groups.destroy', $group))->assertRedirect(route('admin.growth-groups.index'));
        $this->assertDatabaseMissing('growth_groups', ['id' => $group->id]);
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

        // Visiting show auto-marks unread -> read
        $this->get(route('admin.registrations.show', $registration))->assertOk();
        $registration->refresh();
        $this->assertSame(RegistrationStatus::Read, $registration->status);
        $this->assertSame($admin->id, $registration->read_by);

        // Update status to archived
        $this->patch(route('admin.registrations.status', $registration), [
            'status' => RegistrationStatus::Archived->value,
        ])->assertRedirect(route('admin.registrations.show', $registration));
        $this->assertSame(RegistrationStatus::Archived, $registration->fresh()?->status);

        // Filter index by archived status
        $this->get(route('admin.registrations.index', ['status' => RegistrationStatus::Archived->value]))
            ->assertOk()
            ->assertSee($registration->fullName());

        // Resend email marks sent and increments retry count
        $this->post(route('admin.registrations.resend', $registration))
            ->assertRedirect(route('admin.registrations.show', $registration));
        $registration->refresh();
        $this->assertSame(EmailDeliveryStatus::Sent, $registration->email_delivery_status);
        $this->assertSame(1, $registration->email_retry_count);
    }
}
