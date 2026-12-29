<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_news_image_without_login(): void
    {
        Storage::fake(News::imageDisk());

        $path = 'news/contoh-berita.jpg';
        Storage::disk(News::imageDisk())->put($path, 'isi gambar berita');

        $news = News::query()->create([
            'title' => 'Berita Gambar',
            'slug' => 'berita-gambar',
            'body' => 'Isi berita',
            'image_path' => $path,
            'published_at' => now(),
        ]);

        $this->get(route('media.show', ['path' => $path]))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');

        $this->get('/berita')
            ->assertOk()
            ->assertSee($news->imageUrl(), false);
    }

    public function test_guest_can_open_facility_image_without_login(): void
    {
        Storage::fake(Facility::imageDisk());

        $path = 'facilities/perpustakaan.jpg';
        Storage::disk(Facility::imageDisk())->put($path, 'isi gambar fasilitas');

        $facility = Facility::query()->create([
            'name' => 'Perpustakaan',
            'description' => 'Ruang baca',
            'image_path' => $path,
        ]);

        $this->get(route('media.show', ['path' => $path]))->assertOk();
        $this->get('/')
            ->assertOk()
            ->assertSee($facility->imageUrl(), false);
    }

    public function test_media_route_does_not_serve_teaching_material_files(): void
    {
        Storage::fake(News::imageDisk());
        Storage::disk(News::imageDisk())->put('teaching-materials/modul.pdf', 'isi modul');

        $this->get(route('media.show', ['path' => 'teaching-materials/modul.pdf']))
            ->assertNotFound();
    }

    public function test_news_published_today_is_visible_to_guest(): void
    {
        $this->assertSame('Asia/Makassar', config('app.timezone'));

        News::query()->create([
            'title' => 'Berita Hari Ini',
            'slug' => 'berita-hari-ini',
            'body' => 'Isi berita hari ini',
            'published_at' => now(),
        ]);

        $this->get('/berita')
            ->assertOk()
            ->assertSee('Berita Hari Ini');
    }
}
