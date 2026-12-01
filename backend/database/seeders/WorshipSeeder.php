<?php

namespace Database\Seeders;

use App\Enums\WorshipSectionType;
use App\Models\WorshipCategory;
use App\Models\WorshipContent;
use Illuminate\Database\Seeder;

class WorshipSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'kids',
                'name' => 'Tabernacle Kids',
                'tagline' => 'Usia 3–12 tahun',
                'description' => 'Ibadah anak yang penuh sukacita untuk menanamkan kasih Kristus sejak dini.',
                'schedule_label' => 'Minggu · 09.00 · Ruang Kids',
                'display_order' => 1,
                'sessions' => [
                    ['title' => 'Ibadah Tabernacle Kids', 'subtitle' => 'Minggu · 09:00', 'body' => 'Ruang Serbaguna'],
                ],
            ],
            [
                'slug' => 'teens',
                'name' => 'Teens Community',
                'tagline' => 'Usia 13–17 tahun',
                'description' => 'Komunitas remaja yang hangat untuk bertumbuh dalam iman, karakter, dan persahabatan.',
                'schedule_label' => 'Sabtu · 16.00 · Ruang Teens',
                'display_order' => 2,
                'sessions' => [
                    ['title' => 'Ibadah Teens Community', 'subtitle' => 'Sabtu · 16:00', 'body' => 'Ruang Teens'],
                ],
            ],
            [
                'slug' => 'youth',
                'name' => 'Youth Service',
                'tagline' => 'Usia 18–30 tahun',
                'description' => 'Ibadah kaum muda dengan pujian penyembahan yang relevan dan firman Tuhan yang membangun.',
                'schedule_label' => 'Sabtu · 17.00 · Ruang Serbaguna',
                'display_order' => 3,
                'sessions' => [
                    ['title' => 'Ibadah Youth Service', 'subtitle' => 'Sabtu · 17:00', 'body' => 'Ruang Serbaguna'],
                ],
            ],
            [
                'slug' => 'raya',
                'name' => 'Ibadah Raya',
                'tagline' => 'Umum',
                'description' => 'Ibadah Minggu bersama seluruh keluarga jemaat dalam tiga jadwal sesi.',
                'schedule_label' => 'Minggu · 06.30, 09.00 & 17.00 · Ruang Ibadah',
                'display_order' => 4,
                'sessions' => [
                    ['title' => 'Ibadah Raya 1', 'subtitle' => 'Minggu · 06:30', 'body' => 'Ruang Ibadah Utama'],
                    ['title' => 'Ibadah Raya 2', 'subtitle' => 'Minggu · 09:00', 'body' => 'Ruang Ibadah Utama'],
                    ['title' => 'Ibadah Raya 3', 'subtitle' => 'Minggu · 17:00', 'body' => 'Ruang Ibadah Utama'],
                ],
            ],
            [
                'slug' => 'pria',
                'name' => 'Kaum Pria',
                'tagline' => 'Persekutuan pria',
                'description' => 'Persekutuan kaum pria untuk saling menguatkan dalam panggilan keluarga dan pekerjaan.',
                'schedule_label' => 'Jumat · 16.00 · -',
                'display_order' => 5,
                'sessions' => [
                    ['title' => 'Persekutuan Kaum Pria', 'subtitle' => 'Jumat · 16:00', 'body' => 'Informasi Menyusul'],
                ],
            ],
            [
                'slug' => 'wanita',
                'name' => 'Kaum Wanita',
                'tagline' => 'Persekutuan wanita',
                'description' => 'Persekutuan kaum wanita dalam doa, firman Tuhan, dan kasih persaudaraan.',
                'schedule_label' => 'Sabtu · 17.00 · -',
                'display_order' => 6,
                'sessions' => [
                    ['title' => 'Persekutuan Kaum Wanita', 'subtitle' => 'Sabtu · 17:00', 'body' => 'Informasi Menyusul'],
                ],
            ],
        ];

        foreach ($categories as $data) {
            $sessions = $data['sessions'];
            unset($data['sessions']);

            $category = WorshipCategory::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );

            foreach ($sessions as $index => $session) {
                WorshipContent::updateOrCreate(
                    [
                        'worship_category_id' => $category->id,
                        'section_type' => WorshipSectionType::Schedule,
                        'title' => $session['title'],
                    ],
                    [
                        'subtitle' => $session['subtitle'],
                        'body' => $session['body'],
                        'display_order' => $index + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
