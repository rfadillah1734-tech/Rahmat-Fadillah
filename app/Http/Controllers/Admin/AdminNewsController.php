<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminNewsController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', $this->viewData());
    }

    public function create(): View
    {
        return $this->index();
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = $this->storeImage($request);

        News::query()->create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['title']),
            'body' => $data['body'],
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.index', $this->viewData($news));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $oldPath = $news->image_path;
        $imagePath = $oldPath;

        if ($request->hasFile('image')) {
            $imagePath = $this->storeImage($request);
        } elseif ($request->boolean('remove_image')) {
            $imagePath = null;
        }

        $news->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['title'], $news->id),
            'body' => $data['body'],
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? null,
        ]);

        if ($oldPath !== $imagePath) {
            $this->deleteImage($oldPath);
        }

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $path = $news->image_path;
        $news->delete();
        $this->deleteImage($path);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(?News $editingNews = null): array
    {
        return [
            'items' => News::query()->orderByDesc('published_at')->orderByDesc('id')->paginate(10)->withQueryString(),
            'editingNews' => $editingNews,
        ];
    }

    private function storeImage(NewsRequest $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('news', News::imageDisk());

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

        Storage::disk(News::imageDisk())->delete($path);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'berita';
        $slug = $base;
        $suffix = 2;

        while (News::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
