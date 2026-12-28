<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Perpustakaan Pusat & Ruang Baca Digital',
                'description' => 'Akses 85.000+ koleksi buku cetak, jurnal ilmiah bereputasi, dan ruang diskusi kelompok berkapasitas 400 mahasiswa.',
                'image_path' => 'images/fasilitas-perpustakaan.jpg',
            ],
            [
                'name' => 'Laboratorium Microteaching Terpadu',
                'description' => 'Ruang simulasi mengajar dilengkapi perekam video dan sistem umpan balik sejawat untuk calon guru.',
                'image_path' => null,
            ],
            [
                'name' => 'Studio Produksi Media Pembelajaran',
                'description' => 'Fasilitas perekaman materi ajar video, animasi edukasi, dan modul interaktif bagi dosen dan mahasiswa.',
                'image_path' => null,
            ],
        ];

        foreach ($items as $item) {
            Facility::query()->updateOrCreate(
                ['name' => $item['name']],
                $item,
            );
        }
    }
}
