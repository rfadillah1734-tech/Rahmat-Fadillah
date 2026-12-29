<?php

namespace Tests\Feature;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use App\Support\SampleFileGenerator;
use Database\Seeders\StudyProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTeachingMaterialTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'admin.name' => 'Admin Uji',
            'admin.email' => 'admin@up.ac.id',
            'admin.password' => 'kata-sandi-rahasia',
        ]);

        Storage::fake(TeachingMaterial::fileDisk());
    }

    private function loginAsAdmin(): void
    {
        $this->post('/login', [
            'email' => 'admin@up.ac.id',
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('admin.dashboard'));
    }

    private function fakeUpload(string $name, string $extension): UploadedFile
    {
        $samplePath = 'pengujian/sampel.'.$extension;
        $content = SampleFileGenerator::ensure($samplePath, 'Judul Uji', 'Penulis Uji', '', TeachingMaterial::fileDisk());

        return UploadedFile::fake()->createWithContent($name, (string) Storage::disk(TeachingMaterial::fileDisk())->get($samplePath));
    }

    public function test_guest_cannot_open_admin_pages(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/login')->assertStatus(200)->assertSee('Masuk ke Dashboard');
    }

    public function test_login_uses_configured_admin_credentials_and_logout_works(): void
    {
        $this->post('/login', [
            'email' => 'admin@up.ac.id',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin@up.ac.id',
            'password' => 'kata-sandi-rahasia',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->get('/admin')->assertStatus(200)->assertSee('Admin Uji (admin@up.ac.id)');

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_create_edit_and_delete_teaching_material(): void
    {
        $this->seed(StudyProgramSeeder::class);
        $program = StudyProgram::query()->firstOrFail();
        $this->loginAsAdmin();

        $this->post(route('admin.materials.store'), [
            'study_program_id' => $program->id,
            'title' => 'Modul Ajar Statistika Pendidikan',
            'type' => 'modul_ajar',
            'semester' => 3,
            'author' => 'Dr. Ratna Sari, M.Pd.',
            'description' => 'Deskripsi uji',
            'is_published' => '1',
            'file' => $this->fakeUpload('modul.pdf', 'pdf'),
        ])->assertRedirect(route('admin.materials.index'))->assertSessionHas('status');

        $material = TeachingMaterial::query()->where('slug', 'modul-ajar-statistika-pendidikan')->firstOrFail();
        $this->assertTrue($material->is_published);
        $this->assertSame(0, $material->download_count);
        Storage::disk(TeachingMaterial::fileDisk())->assertExists($material->file_path);

        $this->get(route('materials.show', $material->slug))->assertStatus(200);
        $this->get(route('admin.materials.edit', $material))->assertStatus(200)->assertSee('Ubah Perangkat Ajar');

        $this->put(route('admin.materials.update', $material), [
            'study_program_id' => $program->id,
            'title' => 'Modul Ajar Statistika Pendidikan Revisi',
            'type' => 'modul_ajar',
            'semester' => 4,
            'author' => 'Dr. Ratna Sari, M.Pd.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.materials.index'));

        $material->refresh();
        $this->assertSame('Modul Ajar Statistika Pendidikan Revisi', $material->title);
        $this->assertSame('modul-ajar-statistika-pendidikan', $material->slug);
        $this->assertSame(4, $material->semester);
        $this->assertFalse($material->is_published);
        $this->get(route('materials.show', $material->slug))->assertStatus(404);
        $this->get(route('materials.download', $material->slug))->assertStatus(404);

        $oldPath = $material->file_path;
        $this->put(route('admin.materials.update', $material), [
            'study_program_id' => $program->id,
            'title' => $material->title,
            'type' => 'asesmen',
            'semester' => 4,
            'author' => $material->author,
            'is_published' => '1',
            'file' => $this->fakeUpload('asesmen.docx', 'docx'),
        ])->assertRedirect(route('admin.materials.index'));

        $material->refresh();
        $this->assertNotSame($oldPath, $material->file_path);
        Storage::disk(TeachingMaterial::fileDisk())->assertExists($material->file_path);
        Storage::disk(TeachingMaterial::fileDisk())->assertMissing($oldPath);

        $newPath = $material->file_path;
        $this->delete(route('admin.materials.destroy', $material))
            ->assertRedirect(route('admin.materials.index'));

        $this->assertDatabaseMissing('teaching_materials', ['id' => $material->id]);
        Storage::disk(TeachingMaterial::fileDisk())->assertMissing($newPath);
    }

    public function test_upload_validation_accepts_docx_and_pptx_and_rejects_invalid_files(): void
    {
        $this->seed(StudyProgramSeeder::class);
        $program = StudyProgram::query()->firstOrFail();
        $this->loginAsAdmin();

        $payload = [
            'study_program_id' => $program->id,
            'title' => 'Media Uji Validasi',
            'type' => 'media',
            'semester' => 2,
            'author' => 'Dosen Uji',
            'is_published' => '1',
        ];

        $this->post(route('admin.materials.store'), $payload)
            ->assertSessionHasErrors('file');

        $this->post(route('admin.materials.store'), $payload + ['file' => $this->fakeUpload('media.pptx', 'pptx')])
            ->assertRedirect(route('admin.dashboard'));

        $this->post(route('admin.materials.store'), array_merge($payload, ['title' => 'Berkas Salah'], [
            'file' => UploadedFile::fake()->createWithContent('berkas.txt', 'isi teks biasa'),
        ]))->assertSessionHasErrors('file');

        $this->post(route('admin.materials.store'), array_merge($payload, ['title' => 'Berkas Terlalu Besar'], [
            'file' => UploadedFile::fake()->create('besar.pdf', 4097, 'application/pdf'),
        ]))->assertSessionHasErrors('file');

        $this->post(route('admin.materials.store'), array_merge($payload, [
            'title' => 'Jenis Salah',
            'type' => 'tidak_ada',
            'semester' => 9,
            'file' => $this->fakeUpload('modul.pdf', 'pdf'),
        ]))->assertSessionHasErrors(['type', 'semester']);
    }
}
