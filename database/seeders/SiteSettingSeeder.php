<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'sambutan' => 'Selamat datang di portal digital Universitas Pendidikan. Melalui keterbukaan informasi akademik dan repositori perangkat ajar terkurasi, kami mengundang seluruh sivitas akademika dan praktisi pendidikan untuk terus berinovasi demi kemajuan pembelajaran di Indonesia.',
            'visi' => 'Menjadi universitas rujukan di Asia Tenggara dalam pengembangan ilmu pendidikan, teknologi pembelajaran, dan pemberdayaan pendidik pada tahun 2035.',
            'misi' => implode("\n", [
                'Pendidikan Berkualitas: Menyelenggarakan pembelajaran yang adaptif, humanis, dan berbasis riset kelas.',
                'Riset & Inovasi Ajar: Mengembangkan perangkat ajar terbuka yang dapat dimanfaatkan sekolah di seluruh nusantara.',
                'Pengabdian Masyarakat: Bermitra aktif dengan dinas pendidikan dan komunitas guru untuk pemerataan mutu.',
                'Tata Kelola Transparan: Mewujudkan layanan akademik digital yang akuntabel, cepat, dan ramah pengguna.',
            ]),
        ];

        foreach ($settings as $key => $value) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }
    }
}
