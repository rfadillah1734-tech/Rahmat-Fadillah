<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class AdminStudyProgramController extends Controller
{
    public function index(): View
    {
        return view('admin.study-programs.index', $this->viewData());
    }

    public function create(): View
    {
        return $this->index();
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();

        StudyProgram::query()->create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['name']),
            'level' => $data['level'],
            'description' => $data['description'],
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.index', $this->viewData($studyProgram));
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->validated();

        $studyProgram->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['name'], $studyProgram->id),
            'level' => $data['level'],
            'description' => $data['description'],
        ]);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(?StudyProgram $editingProgram = null): array
    {
        return [
            'items' => StudyProgram::query()->withCount('teachingMaterials')->orderBy('name')->paginate(10)->withQueryString(),
            'editingProgram' => $editingProgram,
        ];
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'program-studi';
        $slug = $base;
        $suffix = 2;

        while (StudyProgram::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
