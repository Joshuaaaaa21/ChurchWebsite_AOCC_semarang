<?php

namespace Database\Seeders;

use App\Enums\SiteContentType;
use App\Models\SiteContent;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Identity
            [
                'section' => 'identity',
                'content_key' => 'brand_name',
                'content_type' => SiteContentType::Text,
                'label' => 'Nama Singkat Gereja',
                'content_value' => 'AOCC Semarang',
                'display_order' => 1,
            ],
            [
                'section' => 'identity',
                'content_key' => 'brand_full_name',
                'content_type' => SiteContentType::Text,
                'label' => 'Nama Resmi Gereja',
                'content_value' => 'Alfa-Omega Community Church (GBT KAO Ngesrep)',
                'display_order' => 2,
            ],
            [
                'section' => 'identity',
                'content_key' => 'church_address',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Alamat Gereja',
                'content_value' => 'Jl. Prof. Soedarto Jl. Ngesrep Tim. No.50, Sumurboto, Kec. Banyumanik, Kota Semarang, Jawa Tengah 50269',
                'display_order' => 3,
            ],
            [
                'section' => 'identity',
                'content_key' => 'church_maps_url',
                'content_type' => SiteContentType::Url,
                'label' => 'Tautan Google Maps',
                'content_value' => 'https://www.google.com/maps/search/?api=1&query=GBT+KAO+Ngesrep+AOCC+Semarang+Jl+Prof+Soedarto+No+50+Sumurboto+Banyumanik',
                'display_order' => 4,
            ],
            [
                'section' => 'identity',
                'content_key' => 'church_email',
                'content_type' => SiteContentType::Email,
                'label' => 'Email Resmi Gereja',
                'content_value' => 'gbtngesrep@gmail.com',
                'display_order' => 5,
            ],
            [
                'section' => 'identity',
                'content_key' => 'church_whatsapp',
                'content_type' => SiteContentType::Text,
                'label' => 'Nomor WhatsApp Resmi',
                'content_value' => '082226604645',
                'display_order' => 6,
            ],

            // Welcome / Hero
            [
                'section' => 'welcome',
                'content_key' => 'hero_script_title',
                'content_type' => SiteContentType::Text,
                'label' => 'Judul Hero (Script)',
                'content_value' => 'Welcome Home',
                'display_order' => 1,
            ],
            [
                'section' => 'welcome',
                'content_key' => 'hero_subtitle',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Subjudul Hero',
                'content_value' => 'Sebuah rumah untuk bertumbuh bersama. Kami menantikan Anda dan keluarga di setiap ibadah.',
                'display_order' => 2,
            ],
            [
                'section' => 'welcome',
                'content_key' => 'hero_cta_label',
                'content_type' => SiteContentType::Text,
                'label' => 'Teks Tombol Hero',
                'content_value' => 'Daftar Sebagai Anggota',
                'display_order' => 3,
            ],
            [
                'section' => 'welcome',
                'content_key' => 'hero_background_image',
                'content_type' => SiteContentType::Image,
                'label' => 'Path Foto Latar Hero',
                'content_value' => 'assets/images/hero/hero-worship-bg.png',
                'display_order' => 4,
            ],

            // About & Mengenal Kami Lebih Dekat
            [
                'section' => 'about',
                'content_key' => 'about_lead',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Paragraf Utama Tentang Kami',
                'content_value' => 'Alfa-Omega Community Church (AOCC) Semarang adalah komunitas gereja yang percaya bahwa setiap orang layak mendapat tempat, dikasihi, dan dimuridkan. Dari anak-anak hingga lansia, kami bertumbuh bersama dalam firman dan kasih.',
                'display_order' => 1,
            ],
            [
                'section' => 'about',
                'content_key' => 'about_vision',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Visi Gereja',
                'content_value' => 'Menjadi gereja yang menghadirkan kasih Kristus dan membawa dampak bagi kota Semarang.',
                'display_order' => 2,
            ],
            [
                'section' => 'about',
                'content_key' => 'about_mission',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Misi Gereja',
                'content_value' => 'Memuridkan setiap generasi, membangun komunitas yang hangat, dan melayani dengan sukacita.',
                'display_order' => 3,
            ],
            [
                'section' => 'about',
                'content_key' => 'prinsip_title',
                'content_type' => SiteContentType::Text,
                'label' => 'Judul Popup Prinsip Pelayanan',
                'content_value' => "Nilai-Nilai Pelayanan GBT Ngesrep\n“Prinsip Pelayanan”",
                'display_order' => 4,
            ],
            [
                'section' => 'about',
                'content_key' => 'prinsip_rows',
                'content_type' => SiteContentType::List,
                'label' => 'Daftar Nilai BETHEL (Prinsip Pelayanan)',
                'content_value' => json_encode([
                    ['label' => 'BIBLE', 'text' => 'Alkitab memegang otoritas tertinggi'],
                    ['label' => 'EXCELLENT', 'text' => 'Memberikan yang terbaik (Commitment, Integrity, Extra Ordinary)'],
                    ['label' => 'TEACHEABLE', 'text' => 'Bersedia untuk diajar dan belajar'],
                    ['label' => 'HEART', 'text' => 'Hati untuk Tuhan'],
                    ['label' => 'EXPERIENCING GOD', 'text' => 'Mengalami Tuhan dalam persekutuan pribadi'],
                    ['label' => 'LOVE', 'text' => 'Hidup dalam kasih (Forgive & Forget)'],
                ], JSON_UNESCAPED_UNICODE),
                'display_order' => 5,
            ],
            [
                'section' => 'about',
                'content_key' => 'gerakan_title',
                'content_type' => SiteContentType::Text,
                'label' => 'Judul Popup Gerakan Gereja',
                'content_value' => 'Gereja Yang Digerakkan Dengan Tujuan',
                'display_order' => 6,
            ],
            [
                'section' => 'about',
                'content_key' => 'gerakan_rows',
                'content_type' => SiteContentType::List,
                'label' => 'Daftar Gerakan 5 Tujuan Gereja',
                'content_value' => json_encode([
                    ['label' => 'Pemuridan', 'text' => '“Mengajar mereka untuk melakukan segala sesuatu yang telah Kuperintahkan kepadamu.” (Mat. 28:20)'],
                    ['label' => 'Penginjilan', 'text' => '“Pergilah dan jadikanlah semua bangsa murid-Ku” (Mat. 28:19)'],
                    ['label' => 'Persekutuan', 'text' => '“Membaptis mereka di dalam nama Bapa dan Putra dan Roh Kudus” (Mat. 28:19)'],
                    ['label' => 'Pelayanan', 'text' => '“Kasihilah sesamamu manusia seperti dirimu sendiri” (Mat. 22:39)'],
                    ['label' => 'Penyembahan', 'text' => '“Kasihilah Tuhan, Allahmu, dengan segenap hatimu dan dengan segenap jiwamu dan dengan segenap akal budimu” (Mat. 22:37)'],
                ], JSON_UNESCAPED_UNICODE),
                'display_order' => 7,
            ],

            // Informasi AOCC & Artikel
            [
                'section' => 'artikel',
                'content_key' => 'informasi_title',
                'content_type' => SiteContentType::Text,
                'label' => 'Judul Informasi AOCC',
                'content_value' => 'Informasi AOCC',
                'display_order' => 1,
            ],
            [
                'section' => 'artikel',
                'content_key' => 'informasi_intro',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Paragraf Pembuka Informasi AOCC',
                'content_value' => 'Dalam perjalanan pelayanan, sebuah gereja membutuhkan fondasi yang kokoh agar setiap jemaat dan pelayan Tuhan dapat melangkah dalam satu visi yang sama. Melalui gerakan AOCC (Alfa Omega Christian Community), GBT Ngesrep berkomitmen untuk menghadirkan komunitas Kristen yang tidak hanya bertumbuh secara jumlah, tetapi juga berakar kuat dalam pengenalan akan Tuhan.',
                'display_order' => 2,
            ],
            [
                'section' => 'artikel',
                'content_key' => 'informasi_closing',
                'content_type' => SiteContentType::Longtext,
                'label' => 'Paragraf Penutup Informasi AOCC',
                'content_value' => 'AOCC bukan sekadar wadah kegiatan, melainkan keluarga rohani tempat setiap orang saling menguatkan dan diperlengkapi untuk menjadi berkat bagi lingkungan sekitar. Mari bersama-sama menghidupi nilai-nilai ini dan menjadi bagian dari gerakan Tuhan yang membawa dampak nyata.',
                'display_order' => 3,
            ],
        ];

        foreach ($items as $item) {
            SiteContent::updateOrCreate(
                ['content_key' => $item['content_key']],
                $item
            );
        }
    }
}
