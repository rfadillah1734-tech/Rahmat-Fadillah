<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\SampleFileGenerator;
use Illuminate\Database\Seeder;

class TeachingMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::query()->pluck('id', 'slug');

        $items = [
            [
                'slug' => 'modul-ajar-kalkulus-diferensial-berbasis-masalah',
                'study_program_slug' => 'pendidikan-matematika',
                'title' => 'Modul Ajar Kalkulus Diferensial Berbasis Masalah',
                'type' => 'modul_ajar',
                'semester' => 3,
                'author' => 'Dr. Ratna Sari, M.Pd.',
                'description' => 'Modul ajar lengkap untuk mata kuliah Kalkulus Diferensial pada Semester 3 dengan pendekatan pembelajaran berbasis masalah (Problem-Based Learning), mencakup konsep limit fungsi, kekontinuan, turunan, serta aplikasi laju perubahan.',
                'file_path' => 'teaching-materials/modul-ajar-kalkulus-diferensial.pdf',
                'download_count' => 1240,
                'is_published' => true,
            ],
            [
                'slug' => 'rpp-desain-interaksi-pendidikan',
                'study_program_slug' => 'pendidikan-teknologi-informasi',
                'title' => 'RPP Mata Kuliah Desain Interaksi Pendidikan',
                'type' => 'rpp',
                'semester' => 5,
                'author' => 'Budi Santoso, M.Kom.',
                'description' => 'Rencana pelaksanaan pembelajaran 16 pertemuan berbasis proyek untuk perancangan antarmuka media ajar interaktif, lengkap dengan capaian pembelajaran dan strategi evaluasi.',
                'file_path' => 'teaching-materials/rpp-desain-interaksi-pendidikan.docx',
                'download_count' => 845,
                'is_published' => true,
            ],
            [
                'slug' => 'media-pembelajaran-literasi-sastra-nusantara',
                'study_program_slug' => 'pendidikan-guru-sekolah-dasar',
                'title' => 'Media Presentasi Literasi Sastra Nusantara untuk SD',
                'type' => 'media',
                'semester' => 2,
                'author' => 'Dra. Siti Aminah, M.Hum.',
                'description' => 'Slide presentasi interaktif cerita rakyat Nusantara untuk meningkatkan minat baca dan pemahaman literasi siswa sekolah dasar kelas awal.',
                'file_path' => 'teaching-materials/media-literasi-sastra-nusantara.pptx',
                'download_count' => 1092,
                'is_published' => true,
            ],
            [
                'slug' => 'asesmen-diagnostik-pragmatik-dan-wacana-akademik',
                'study_program_slug' => 'pendidikan-bahasa-indonesia',
                'title' => 'Asesmen Diagnostik Pragmatik dan Wacana Akademik',
                'type' => 'asesmen',
                'semester' => 4,
                'author' => 'Dr. Ahmad Fauzi, M.Pd.',
                'description' => 'Instrumen asesmen diagnostik beserta rubrik penilaian keterampilan analisis wacana akademik dan penerapan prinsip pragmatik.',
                'file_path' => 'teaching-materials/asesmen-pragmatik-wacana.pdf',
                'download_count' => 530,
                'is_published' => true,
            ],
            [
                'slug' => 'modul-ajar-logika-matematika-dan-teori-himpunan',
                'study_program_slug' => 'pendidikan-matematika',
                'title' => 'Modul Ajar Logika Matematika dan Teori Himpunan',
                'type' => 'modul_ajar',
                'semester' => 1,
                'author' => 'Prof. Dr. Teguh Prakoso, M.Si.',
                'description' => 'Pengantar logika proposisional, predikat, pembuktian matematis, dan operasi himpunan untuk mahasiswa semester awal.',
                'file_path' => 'teaching-materials/modul-logika-matematika.pdf',
                'download_count' => 1890,
                'is_published' => true,
            ],
            [
                'slug' => 'rpp-pengembangan-aplikasi-pembelajaran-web',
                'study_program_slug' => 'pendidikan-teknologi-informasi',
                'title' => 'RPP Pengembangan Aplikasi Pembelajaran Web',
                'type' => 'rpp',
                'semester' => 6,
                'author' => 'Rina Kusuma, M.T.',
                'description' => 'Rencana pelaksanaan pembelajaran praktikum pengembangan web pendidikan menggunakan arsitektur modern dan pengujian aksesibilitas.',
                'file_path' => 'teaching-materials/rpp-aplikasi-pembelajaran-web.docx',
                'download_count' => 712,
                'is_published' => true,
            ],
            [
                'slug' => 'media-simulasi-pembelajaran-tematik-kelas-rendah',
                'study_program_slug' => 'pendidikan-guru-sekolah-dasar',
                'title' => 'Media Pembelajaran Tematik Ekosistem untuk Kelas Rendah',
                'type' => 'media',
                'semester' => 7,
                'author' => 'Dewi Lestari, M.Pd.',
                'description' => 'Presentasi visual bergambar mengenai ekosistem dan interaksi makhluk hidup untuk mendukung praktik mengajar mahasiswa PGSD.',
                'file_path' => 'teaching-materials/media-tematik-ekosistem.pptx',
                'download_count' => 640,
                'is_published' => true,
            ],
            [
                'slug' => 'asesmen-sumatif-penulisan-artikel-ilmiah',
                'study_program_slug' => 'pendidikan-bahasa-indonesia',
                'title' => 'Asesmen Sumatif Penulisan Artikel Ilmiah',
                'type' => 'asesmen',
                'semester' => 8,
                'author' => 'Dr. Hendri Saputra, M.Hum.',
                'description' => 'Pedoman penskoran, lembar validasi sejawat, dan rubrik evaluasi penulisan artikel ilmiah mahasiswa tingkat akhir.',
                'file_path' => 'teaching-materials/asesmen-artikel-ilmiah.pdf',
                'download_count' => 415,
                'is_published' => true,
            ],
            [
                'slug' => 'draf-modul-evaluasi-pembelajaran-digital',
                'study_program_slug' => 'pendidikan-teknologi-informasi',
                'title' => 'Draf Modul Evaluasi Pembelajaran Digital',
                'type' => 'modul_ajar',
                'semester' => 6,
                'author' => 'Rina Kusuma, M.T.',
                'description' => 'Berkas contoh berstatus draf — tidak boleh tampil atau diunduh publik.',
                'file_path' => 'teaching-materials/draf-evaluasi-pembelajaran-digital.pdf',
                'download_count' => 0,
                'is_published' => false,
            ],
        ];

        foreach ($items as $item) {
            $studyProgramId = $programs->get($item['study_program_slug']);
            if (! $studyProgramId) {
                continue;
            }

            $fileSize = SampleFileGenerator::ensure(
                $item['file_path'],
                $item['title'],
                $item['author'],
                $item['description'],
                TeachingMaterial::fileDisk(),
            );

            TeachingMaterial::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'study_program_id' => $studyProgramId,
                    'title' => $item['title'],
                    'type' => $item['type'],
                    'semester' => $item['semester'],
                    'author' => $item['author'],
                    'description' => $item['description'],
                    'file_path' => $item['file_path'],
                    'file_size' => $fileSize,
                    'download_count' => $item['download_count'],
                    'is_published' => $item['is_published'],
                ],
            );
        }
    }
}
