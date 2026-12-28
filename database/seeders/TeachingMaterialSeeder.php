<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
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
                'description' => 'Modul ajar lengkap untuk mata kuliah Kalkulus Diferensial dengan studi kasus pemodelan masalah nyata.',
                'file_path' => 'teaching-materials/modul-ajar-kalkulus-diferensial.pdf',
                'file_size' => 2516582, // 2,4 MB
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
                'description' => 'Rencana pelaksanaan pembelajaran 16 pertemuan berbasis proyek untuk desain antarmuka media ajar.',
                'file_path' => 'teaching-materials/rpp-desain-interaksi-pendidikan.docx',
                'file_size' => 880640, // 860 KB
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
                'description' => 'Slide presentasi interaktif cerita rakyat Nusantara untuk meningkatkan minat baca siswa kelas dasar.',
                'file_path' => 'teaching-materials/media-literasi-sastra-nusantara.pptx',
                'file_size' => 3250585, // 3,1 MB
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
                'description' => 'Instrumen asesmen diagnostik beserta rubrik penilaian keterampilan analisis wacana akademik.',
                'file_path' => 'teaching-materials/asesmen-pragmatik-wacana.pdf',
                'file_size' => 1153433, // 1,1 MB
                'download_count' => 530,
                'is_published' => true,
            ],
            [
                'slug' => 'draf-modul-evaluasi-pembelajaran-digital',
                'study_program_slug' => 'pendidikan-teknologi-informasi',
                'title' => 'Draf Modul Evaluasi Pembelajaran Digital',
                'type' => 'modul_ajar',
                'semester' => 6,
                'author' => 'Rina Kusuma, M.T.',
                'description' => 'Berkas contoh berstatus draf — tidak boleh tampil di halaman publik.',
                'file_path' => 'teaching-materials/draf-evaluasi-pembelajaran-digital.pdf',
                'file_size' => 1572864, // 1,5 MB
                'download_count' => 0,
                'is_published' => false,
            ],
        ];

        foreach ($items as $item) {
            $studyProgramId = $programs->get($item['study_program_slug']);
            if (! $studyProgramId) {
                continue;
            }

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
                    'file_size' => $item['file_size'],
                    'download_count' => $item['download_count'],
                    'is_published' => $item['is_published'],
                ],
            );
        }
    }
}
