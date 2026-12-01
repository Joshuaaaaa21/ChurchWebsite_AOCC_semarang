<?php

namespace Database\Seeders;

use App\Enums\ContactCategory;
use App\Models\ContactPerson;
use Illuminate\Database\Seeder;

class ContactPersonSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'Sekretariat GBT KAO Ngesrep',
                'role_label' => 'Informasi Umum & Pendaftaran Anggota',
                'whatsapp_number' => '082226604645',
                'whatsapp_url' => 'https://wa.me/6282226604645',
                'category' => ContactCategory::General,
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Tim Pelayanan Ibadah AOCC',
                'role_label' => 'Informasi Jadwal Ibadah & Komsel',
                'whatsapp_number' => '082226604645',
                'whatsapp_url' => 'https://wa.me/6282226604645',
                'category' => ContactCategory::Service,
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Tim Acara & Pelayanan Jemaat',
                'role_label' => 'Koordinasi Acara Gereja',
                'whatsapp_number' => '082226604645',
                'whatsapp_url' => 'https://wa.me/6282226604645',
                'category' => ContactCategory::Event,
                'display_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($contacts as $contact) {
            ContactPerson::updateOrCreate(
                ['name' => $contact['name'], 'category' => $contact['category']],
                $contact
            );
        }
    }
}
