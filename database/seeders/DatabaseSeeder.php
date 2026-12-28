<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminPassword = env('ADMIN_PASSWORD');
        if (is_string($adminPassword) && $adminPassword !== '') {
            User::query()->updateOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@universitaspendidikan.ac.id')],
                [
                    'name' => env('ADMIN_NAME', 'Admin Akademik'),
                    'password' => $adminPassword,
                ],
            );
        }

        $this->call([
            SiteSettingSeeder::class,
            StudyProgramSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            FacilitySeeder::class,
            TeachingMaterialSeeder::class,
        ]);
    }
}
