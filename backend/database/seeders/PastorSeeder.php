<?php

namespace Database\Seeders;

use App\Models\Pastor;
use Illuminate\Database\Seeder;

class PastorSeeder extends Seeder
{
    public function run(): void
    {
        Pastor::updateOrCreate(
            ['name' => 'Pdt. Henoch Edi'],
            [
                'role_title' => 'Gembala Sidang',
                'bio' => 'Melayani dan menggembalakan jemaat Alfa-Omega Community Church (AOCC) Semarang untuk bertumbuh dalam firman Tuhan dan kasih persaudaraan lintas generasi.',
                'photo_path' => 'assets/images/pastors/pdt-henoch-edi.png',
                'photo_alt' => 'Gembala AOCC Semarang — Pdt. Henoch Edi',
                'display_order' => 1,
                'is_active' => true,
            ]
        );
    }
}
