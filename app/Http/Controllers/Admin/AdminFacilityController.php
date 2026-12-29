<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminFacilityController extends Controller
{
    public function index(): View
    {
        return view('admin.facilities.index', $this->viewData());
    }

    public function create(): View
    {
        return $this->index();
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Facility::query()->create([
            'name' => $data['name'],
            'description' => $data['description'],
            'image_path' => $this->storeImage($request),
        ]);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.index', $this->viewData($facility));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $oldPath = $facility->image_path;
        $imagePath = $oldPath;

        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request);
        } elseif ($request->boolean('remove_image')) {
            $imagePath = null;
        }

        $facility->update([
            'name' => $data['name'],
            'description' => $data['description'],
            'image_path' => $imagePath,
        ]);

        if ($oldPath !== $imagePath) {
            $this->deleteImage($oldPath);
        }

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $path = $facility->image_path;
        $facility->delete();
        $this->deleteImage($path);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(?Facility $editingFacility = null): array
    {
        return [
            'items' => Facility::query()->orderBy('id')->paginate(10)->withQueryString(),
            'editingFacility' => $editingFacility,
        ];
    }

    private function storeImage(FacilityRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('facilities', Facility::imageDisk());

        return is_string($path) && $path !== '' ? $path : null;
    }

    private function deleteImage(?string $path): void
    {
        if (! is_string($path) || $path === '') {
            return;
        }

        if (Str::startsWith($path, 'images/') && is_file(public_path($path))) {
            return;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return;
        }

        Storage::disk(Facility::imageDisk())->delete($path);
    }
}
