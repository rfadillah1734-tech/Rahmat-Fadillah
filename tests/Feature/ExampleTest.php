<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_displays_database_content_without_drafts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Seminar Nasional Inovasi Kurikulum Merdeka');
        $response->assertSee('Jadwal Pengisian KRS Semester Genap 2026/2027');
        $response->assertSee('S1 Pendidikan Teknologi Informasi');
        $response->assertSee('Perpustakaan Pusat');
        $response->assertSee('Asesmen Diagnostik Pragmatik dan Wacana Akademik');
        $response->assertDontSee('Draf Modul Evaluasi Pembelajaran Digital');
    }
}
