<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'slug' => 'pendidikan-teknologi-informasi',
                'name' => 'S1 Pendidikan Teknologi Informasi',
                'level' => 'S1',
                'description' => 'Pengembangan media pembelajaran interaktif, sistem e-learning, dan rekayasa perangkat lunak pendidikan.',
            ],
            [
                'slug' => 'pendidikan-matematika',
                'name' => 'S1 Pendidikan Matematika',
                'level' => 'S1',
                'description' => 'Pendekatan pedagogi matematika modern, literasi numerasi, dan pemodelan komputasional.',
            ],
            [
                'slug' => 'pendidikan-bahasa-indonesia',
                'name' => 'S1 Pendidikan Bahasa Indonesia',
                'level' => 'S1',
                'description' => 'Pengajaran bahasa, sastra, literasi akademik, dan pengajaran Bahasa Indonesia bagi Penutur Asing.',
            ],
            [
                'slug' => 'pendidikan-guru-sekolah-dasar',
                'name' => 'S1 Pendidikan Guru Sekolah Dasar',
                'level' => 'S1',
                'description' => 'Pembelajaran tematik terpadu, psikologi perkembangan anak, dan inovasi kelas dasar.',
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::query()->updateOrCreate(
                ['slug' => $program['slug']],
                $program,
            );
        }
    }
}
