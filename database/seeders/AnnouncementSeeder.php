<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'title' => 'Jadwal Pengisian KRS Semester Genap 2026/2027',
                'body' => 'Pengisian KRS dibuka mulai 5 hingga 16 Januari 2027 melalui portal akademik masing-masing program studi.',
                'published_at' => '2026-12-27 08:00:00',
            ],
            [
                'slug' => 'pendaftaran-beasiswa-calon-pendidik-berprestasi-tahap-ii',
                'title' => 'Pendaftaran Beasiswa Calon Pendidik Berprestasi Tahap II',
                'body' => 'Batas akhir pengunggahan berkas transkrip dan surat rekomendasi dosen wali pada 10 Januari 2027.',
                'published_at' => '2026-12-22 09:00:00',
            ],
            [
                'slug' => 'pembaruan-template-rpp-berbasis-outcome-based-education',
                'title' => 'Pembaruan Template RPP Berbasis Outcome-Based Education',
                'body' => 'Seluruh dosen pengampu mata kuliah wajib menggunakan format RPP terbaru yang tersedia di repositori perangkat ajar.',
                'published_at' => '2026-12-15 10:00:00',
            ],
            [
                'slug' => 'layanan-perpustakaan-masa-libur-akhir-semester',
                'title' => 'Jam Layanan Perpustakaan Selama Libur Akhir Semester',
                'body' => 'Perpustakaan Pusat tetap melayani akses ruang baca digital dan peminjaman buku setiap Senin hingga Jumat pukul 08.00–15.00 WIB.',
                'published_at' => '2026-12-08 08:00:00',
            ],
        ];

        foreach ($items as $item) {
            Announcement::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }
}
