<?php

namespace Database\Seeders;

use App\Models\GrowthGroup;
use Illuminate\Database\Seeder;

class GrowthGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            [
                'slug' => 'youth',
                'name' => 'Youth',
                'tagline' => 'Generasi Muda Bertumbuh Bersama',
                'schedule_label' => 'Setiap Minggu · Sesuai Jadwal Kelompok',
                'description' => 'Komunitas bagi generasi muda untuk bertumbuh bersama dalam iman, berkarya dengan sepenuh hati, dan membangun persahabatan yang tulus di dalam Kristus',
                'photo_path' => 'assets/images/growth/youth.png',
                'gallery_images' => [
                    'assets/images/growth/youth.png',
                    'assets/images/events/event-2-worship-night.png',
                    'assets/images/events/event-3-spirit-link.png',
                    'assets/images/events/event-4-yes-project.png',
                ],
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'slug' => 'profesional-muda',
                'name' => 'Profesional Muda',
                'tagline' => 'Iman dan Integritas di Dunia Kerja',
                'schedule_label' => 'Setiap Minggu · Sesuai Jadwal Kelompok',
                'description' => 'Ruang bertumbuh dalam iman dan integritas di tengah kesibukan karier, tuntutan profesional, serta panggilan kerja sehari-hari di dalam Kristus, agar setiap langkah menjadi kesaksian yang hidup.',
                'photo_path' => 'assets/images/growth/profesional-muda.png',
                'gallery_images' => [
                    'assets/images/growth/profesional-muda.png',
                    'assets/images/events/event-1-pendalaman-alkitab.png',
                    'assets/images/growth/keluarga.png',
                    'assets/images/events/event-3-spirit-link.png',
                ],
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'slug' => 'keluarga',
                'name' => 'Keluarga',
                'tagline' => 'Keluarga yang Berakar di dalam Kristus',
                'schedule_label' => 'Setiap Minggu · Sesuai Jadwal Kelompok',
                'description' => 'Keluarga yang berakar di dalam Kristus, saling mengasihi dengan tulus, saling menopang di setiap musim kehidupan, serta bertumbuh dalam kasih karunia dan menjadi kesaksian hidup bagi sesama.',
                'photo_path' => 'assets/images/growth/keluarga.png',
                'gallery_images' => [
                    'assets/images/growth/keluarga.png',
                    'assets/images/events/event-1-pendalaman-alkitab.png',
                    'assets/images/events/event-4-yes-project.png',
                    'assets/images/growth/profesional-muda.png',
                ],
                'display_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($groups as $group) {
            GrowthGroup::updateOrCreate(
                ['slug' => $group['slug']],
                $group
            );
        }
    }
}
