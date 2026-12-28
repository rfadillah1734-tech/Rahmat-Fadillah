<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TeachingMaterialRequest;
use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminTeachingMaterialController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', $this->viewData());
    }

    public function create(): View
    {
        return $this->index();
    }

    public function store(TeachingMaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('teaching-materials', TeachingMaterial::fileDisk());

        if (! is_string($path) || $path === '') {
            abort(500, 'Berkas perangkat ajar gagal disimpan.');
        }

        TeachingMaterial::query()->create([
            'study_program_id' => $data['study_program_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'type' => $data['type'],
            'semester' => $data['semester'],
            'author' => $data['author'],
            'description' => $data['description'] ?? null,
            'file_path' => $path,
            'file_size' => $uploadedFile->getSize(),
            'download_count' => 0,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Perangkat ajar berhasil ditambahkan.');
    }

    public function edit(TeachingMaterial $material): View
    {
        return view('admin.dashboard', $this->viewData($material));
    }

    public function update(TeachingMaterialRequest $request, TeachingMaterial $material): RedirectResponse
    {
        $data = $request->validated();
        $changes = [
            'study_program_id' => $data['study_program_id'],
            'title' => $data['title'],
            'type' => $data['type'],
            'semester' => $data['semester'],
            'author' => $data['author'],
            'description' => $data['description'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ];

        $oldPath = $material->file_path;
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $newPath = $uploadedFile->store('teaching-materials', TeachingMaterial::fileDisk());

            if (! is_string($newPath) || $newPath === '') {
                abort(500, 'Berkas perangkat ajar gagal disimpan.');
            }

            $changes['file_path'] = $newPath;
            $changes['file_size'] = $uploadedFile->getSize();
        }

        $material->update($changes);

        if (isset($changes['file_path']) && $changes['file_path'] !== $oldPath) {
            Storage::disk(TeachingMaterial::fileDisk())->delete($oldPath);
        }

        return redirect()->route('admin.dashboard')
            ->with('status', 'Perangkat ajar berhasil diperbarui.');
    }

    public function destroy(TeachingMaterial $material): RedirectResponse
    {
        $path = $material->file_path;
        $material->delete();
        Storage::disk(TeachingMaterial::fileDisk())->delete($path);

        return redirect()->route('admin.dashboard')
            ->with('status', 'Perangkat ajar berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(?TeachingMaterial $editingMaterial = null): array
    {
        $materials = TeachingMaterial::query()
            ->with('studyProgram')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return [
            'materials' => $materials,
            'editingMaterial' => $editingMaterial,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'types' => TeachingMaterial::TYPES,
            'stats' => [
                'totalMaterials' => TeachingMaterial::query()->count(),
                'totalDownloads' => (int) TeachingMaterial::query()->sum('download_count'),
                'studyPrograms' => StudyProgram::query()->count(),
                'drafts' => TeachingMaterial::query()->where('is_published', false)->count(),
            ],
        ];
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'perangkat-ajar';
        $slug = $base;
        $suffix = 2;

        while (TeachingMaterial::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
