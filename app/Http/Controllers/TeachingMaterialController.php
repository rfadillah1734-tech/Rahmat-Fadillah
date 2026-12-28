<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use App\Models\TeachingMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TeachingMaterialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $prodi = trim((string) $request->query('prodi', ''));
        $type = trim((string) $request->query('jenis', ''));
        $semesterRaw = trim((string) $request->query('semester', ''));
        $semester = ctype_digit($semesterRaw) && (int) $semesterRaw >= 1 && (int) $semesterRaw <= 8
            ? (int) $semesterRaw
            : null;

        if (! array_key_exists($type, TeachingMaterial::TYPES)) {
            $type = '';
        }

        $query = TeachingMaterial::query()
            ->with('studyProgram')
            ->published();

        if ($search !== '') {
            $term = mb_strtolower($search, 'UTF-8');
            $query->whereRaw('LOWER(title) LIKE ?', ['%'.$term.'%']);
        }

        if ($prodi !== '') {
            $query->whereHas('studyProgram', function ($subQuery) use ($prodi) {
                $subQuery->where('slug', $prodi);
            });
        }

        if ($type !== '') {
            $query->where('type', $type);
        }

        if ($semester !== null) {
            $query->where('semester', $semester);
        }

        $materials = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('materials.index', [
            'materials' => $materials,
            'studyPrograms' => StudyProgram::query()->orderBy('name')->get(),
            'types' => TeachingMaterial::TYPES,
            'filters' => [
                'q' => $search,
                'prodi' => $prodi,
                'jenis' => $type,
                'semester' => $semester,
            ],
            'hasActiveFilters' => $search !== '' || $prodi !== '' || $type !== '' || $semester !== null,
        ]);
    }

    public function show(string $slug): View
    {
        $material = TeachingMaterial::query()
            ->with('studyProgram')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('materials.show', [
            'material' => $material,
        ]);
    }

    public function download(string $slug): StreamedResponse
    {
        $material = TeachingMaterial::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $disk = Storage::disk(TeachingMaterial::fileDisk());
        abort_unless($disk->exists($material->file_path), 404);

        $material->increment('download_count');

        $downloadName = Str::slug($material->title).'.'.strtolower($material->fileExtension());

        return $disk->download($material->file_path, $downloadName);
    }
}
