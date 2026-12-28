<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'seminar-nasional-inovasi-kurikulum-merdeka',
                'title' => 'Seminar Nasional Inovasi Kurikulum Merdeka dan Pembelajaran Digital',
                'body' => 'Fakultas Ilmu Pendidikan menghimpun 320 dosen dan guru mitra untuk merumuskan perangkat ajar adaptif berbasis proyek di sekolah menengah.',
                'image_path' => 'images/berita-seminar.jpg',
                'published_at' => '2026-12-26 09:00:00',
            ],
            [
                'slug' => 'tim-mahasiswa-raih-medali-emas-media-ajar',
                'title' => 'Tim Mahasiswa Raih Medali Emas Lomba Media Ajar Nasional',
                'body' => 'Aplikasi simulasi geometri interaktif karya mahasiswa Pendidikan Matematika unggul di tingkat nasional.',
                'image_path' => null,
                'published_at' => '2026-12-21 10:30:00',
            ],
            [
                'slug' => 'kemitraan-riset-45-sekolah-laboratorium',
                'title' => 'Kemitraan Riset dengan 45 Sekolah Laboratorium Daerah',
                'body' => 'Program pendampingan praktik mengajar mahasiswa semester akhir diperluas ke wilayah pesisir.',
                'image_path' => null,
                'published_at' => '2026-12-18 14:00:00',
            ],
            [
                'slug' => 'lokakarya-penulisan-modul-ajar-interaktif',
                'title' => 'Lokakarya Penulisan Modul Ajar Interaktif bagi Dosen Baru',
                'body' => 'Pusat Pengembangan Pembelajaran mengadakan pelatihan penyusunan modul ajar digital yang siap diunggah ke repositori terbuka kampus.',
                'image_path' => null,
                'published_at' => '2026-12-10 08:30:00',
            ],
        ];

        foreach ($items as $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }
}
