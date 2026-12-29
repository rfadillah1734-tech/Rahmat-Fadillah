<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class AdminAnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', $this->viewData());
    }

    public function create(): View
    {
        return $this->index();
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Announcement::query()->create([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['title']),
            'body' => $data['body'],
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.index', $this->viewData($announcement));
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        $announcement->update([
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['slug'] ?? $data['title'], $announcement->id),
            'body' => $data['body'],
            'published_at' => $data['published_at'] ?? null,
        ]);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(?Announcement $editingAnnouncement = null): array
    {
        return [
            'items' => Announcement::query()->orderByDesc('published_at')->orderByDesc('id')->paginate(10)->withQueryString(),
            'editingAnnouncement' => $editingAnnouncement,
        ];
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'pengumuman';
        $slug = $base;
        $suffix = 2;

        while (Announcement::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
