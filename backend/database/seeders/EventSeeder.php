<?php

namespace Database\Seeders;

use App\Models\ContactPerson;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $defaultContact = ContactPerson::query()->orderBy('display_order')->first();

        $events = [
            [
                'slug' => 'pendalaman-alkitab',
                'title' => 'Pendalaman Alkitab',
                'thumbnail_path' => 'assets/images/events/event-1-pendalaman-alkitab.png',
                'thumbnail_alt' => 'Acara Pendalaman Alkitab AOCC Semarang',
                'short_description' => 'Belajar firman secara mendalam bersama komunitas kecil.',
                'description' => 'Belajar firman secara mendalam bersama komunitas kecil yang saling menguatkan, mendoakan, dan menolong kita menerapkan kebenaran Tuhan dalam keseharian.',
                'venue_name' => 'Online',
                'address' => 'Online (Zoom / Komunitas AOCC Semarang)',
                'starts_at' => '2026-11-21 19:00:00',
                'ends_at' => '2026-11-21 20:30:00',
                'external_url' => '#pendaftaran',
                'external_link_label' => 'Daftar Sebagai Anggota AOCC Semarang',
                'contact_person_id' => $defaultContact?->id,
                'is_published' => true,
            ],
            [
                'slug' => 'worship-night',
                'title' => 'Worship Night',
                'thumbnail_path' => 'assets/images/events/event-2-worship-night.png',
                'thumbnail_alt' => 'Acara Worship Night AOCC Semarang',
                'short_description' => 'Satu malam penuh penyembahan dan doa bersama.',
                'description' => 'Satu malam penuh penyembahan dan doa bersama untuk masuk lebih dalam ke hadirat Tuhan, menaikkan syafaat, dan mengalami pemulihan rohani.',
                'venue_name' => 'Ruang Ibadah Utama',
                'address' => 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Banyumanik, Semarang',
                'starts_at' => '2026-11-28 19:00:00',
                'ends_at' => '2026-11-28 21:00:00',
                'external_url' => '#pendaftaran',
                'external_link_label' => 'Daftar Sebagai Anggota AOCC Semarang',
                'contact_person_id' => $defaultContact?->id,
                'is_published' => true,
            ],
            [
                'slug' => 'spirit-link',
                'title' => 'Spirit Link',
                'thumbnail_path' => 'assets/images/events/event-3-spirit-link.png',
                'thumbnail_alt' => 'Acara Spirit Link AOCC Semarang',
                'short_description' => 'Pertemuan yang dipimpin Roh untuk generasi muda.',
                'description' => 'Pertemuan yang dipimpin Roh untuk generasi muda agar mereka bertumbuh dalam iman, menemukan panggilan hidup, dan berjalan dalam kehendak Tuhan.',
                'venue_name' => 'Ruang Serbaguna',
                'address' => 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Banyumanik, Semarang',
                'starts_at' => '2026-12-05 19:00:00',
                'ends_at' => '2026-12-05 21:00:00',
                'external_url' => '#pendaftaran',
                'external_link_label' => 'Daftar Sebagai Anggota AOCC Semarang',
                'contact_person_id' => $defaultContact?->id,
                'is_published' => true,
            ],
            [
                'slug' => 'yes-project',
                'title' => 'YES Project',
                'thumbnail_path' => 'assets/images/events/event-4-yes-project.png',
                'thumbnail_alt' => 'Acara YES Project AOCC Semarang',
                'short_description' => 'Pendaftaran pelayan gereja dengan kegerakan hati',
                'description' => 'Pendaftaran pelayan gereja, membuka kesempatan bagi setiap jemaat untuk melayani dengan kasih Kristus, menjangkau sesama, dan membawa berkat nyata.',
                'venue_name' => 'Ruang Serbaguna',
                'address' => 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Banyumanik, Semarang',
                'starts_at' => '2026-12-12 19:00:00',
                'ends_at' => '2026-12-12 21:00:00',
                'external_url' => '#pendaftaran',
                'external_link_label' => 'Daftar Sebagai Anggota AOCC Semarang',
                'contact_person_id' => $defaultContact?->id,
                'is_published' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(
                ['slug' => $event['slug']],
                $event
            );
        }
    }
}
