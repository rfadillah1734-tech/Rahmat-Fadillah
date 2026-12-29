<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class NewsController extends Controller
{
    private const PER_PAGE = 6;

    /** Daftar gabungan berita dan pengumuman, dengan tab jenis dan pencarian judul. */
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $search = is_string($q) ? trim($q) : '';
        $type = $request->query('jenis');
        $type = in_array($type, ['berita', 'pengumuman'], true) ? $type : '';

        // LOWER + LIKE berjalan sama di MySQL dan PostgreSQL.
        $fetch = fn (string $model) => $model::query()
            ->published()
            ->when($search !== '', fn ($query) => $query->whereRaw(
                'LOWER(title) LIKE ?',
                ['%'.mb_strtolower($search, 'UTF-8').'%'],
            ))
            ->get();

        $items = collect()
            ->concat($type !== 'pengumuman' ? $fetch(News::class) : [])
            ->concat($type !== 'berita' ? $fetch(Announcement::class) : [])
            ->sortByDesc('published_at')
            ->values();

        $page = LengthAwarePaginator::resolveCurrentPage();

        $paginator = new LengthAwarePaginator(
            $items->forPage($page, self::PER_PAGE)->values(),
            $items->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url()],
        );

        return view('news.index', [
            'items' => $paginator->withQueryString(),
            'search' => $search,
            'type' => $type,
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::query()->published()->where('slug', $slug)->firstOrFail();

        return $this->detail($news, 'Berita');
    }

    public function showAnnouncement(string $slug): View
    {
        $announcement = Announcement::query()->published()->where('slug', $slug)->firstOrFail();

        return $this->detail($announcement, 'Pengumuman');
    }

    private function detail(News|Announcement $item, string $label): View
    {
        return view('news.show', [
            'item' => $item,
            'label' => $label,
            'latestAnnouncements' => Announcement::query()
                ->published()
                ->when($item instanceof Announcement, fn ($query) => $query->whereKeyNot($item->getKey()))
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
