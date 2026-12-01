<?php

namespace Database\Seeders;

use App\Models\Sermon;
use Illuminate\Database\Seeder;

class SermonSeeder extends Seeder
{
    public function run(): void
    {
        $sermons = [
            [
                'title' => 'Hidup yang Berpusat pada Kasih',
                'speaker_name' => 'Pdt. Henoch Edi',
                'sermon_date' => '2026-11-08',
                'sermon_time' => '17:00',
                'youtube_url' => 'https://www.youtube.com/@AOCCSemarang',
                'youtube_video_id' => null,
                'thumbnail_path' => 'assets/images/sermons/sermon-1-raja-berhati-hamba.png',
                'summary' => 'Kasih dalam kekristenan bukan sekadar perasaan hangat atau emosi sesaat, melainkan keputusan dan tindakan yang berakar pada kasih Kristus yang terlebih dahulu mengasihi kita (1 Yohanes 4:19). Ketika kasih menjadi pusat kehidupan, cara kita memandang Tuhan, diri sendiri, dan sesama ikut diubahkan.',
                'display_order' => 1,
                'is_published' => true,
            ],
            [
                'title' => 'Iman di Tengah Badai',
                'speaker_name' => 'Pdt. Henoch Edi',
                'sermon_date' => '2026-11-01',
                'sermon_time' => '19:00',
                'youtube_url' => 'https://www.youtube.com/@AOCCSemarang',
                'youtube_video_id' => null,
                'thumbnail_path' => 'assets/images/sermons/sermon-2-kekuatan-doa.png',
                'summary' => 'Di tengah tantangan dan ketidakpastian hidup, doa dan iman kepada Kristus menjadi jangkar yang kokoh. Tuhan tidak pernah meninggalkan umat-Nya saat badai menerpa; Ia hadir membawa damai sejahtera dan kekuatan baru setiap hari.',
                'display_order' => 2,
                'is_published' => true,
            ],
            [
                'title' => 'Rumah yang Dibangun di Atas Batu',
                'speaker_name' => 'Pdt. Henoch Edi',
                'sermon_date' => '2026-10-26',
                'sermon_time' => '17:00',
                'youtube_url' => 'https://www.youtube.com/@AOCCSemarang',
                'youtube_video_id' => null,
                'thumbnail_path' => 'assets/images/sermons/sermon-3-pilihlah-kehidupan.png',
                'summary' => 'Memilih kehidupan berarti membangun fondasi hidup dan keluarga di atas ketaatan pada Firman Tuhan (Ulangan 30:19). Saat kita mendengar dan melakukan firman-Nya, kehidupan kita akan tetap teguh berdiri.',
                'display_order' => 3,
                'is_published' => true,
            ],
        ];

        foreach ($sermons as $sermon) {
            Sermon::updateOrCreate(
                ['title' => $sermon['title'], 'sermon_date' => $sermon['sermon_date']],
                $sermon
            );
        }
    }
}
