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
        $adminPassword = config('admin.password');
        if (is_string($adminPassword) && $adminPassword !== '') {
            User::query()->updateOrCreate(
                ['email' => config('admin.email')],
                [
                    'name' => config('admin.name'),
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
