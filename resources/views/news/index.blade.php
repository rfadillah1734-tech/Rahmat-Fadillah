<x-layout title="Berita & Pengumuman — Portal Universitas Pendidikan" active="news">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section-sm">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-sm">
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita &amp; Pengumuman Kampus</h1>
            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-prose">
                Ikuti kabar kegiatan akademik, riset pendidikan, serta pengumuman resmi administrasi Universitas Pendidikan.
            </p>
        </div>
    </section>

    <section class="py-section-sm bg-light-background">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-lg">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
                <nav aria-label="Jenis informasi" class="flex flex-wrap gap-gutter-sm">
                    @foreach (['' => 'Semua', 'berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $key => $label)
                        <a
                            href="{{ route('news.index', array_filter(['jenis' => $key, 'q' => $search], 'strlen')) }}"
                            @if ($type === $key) aria-current="page" @endif
                            @class([
                                'inline-flex items-center min-h-[44px] px-gutter-md rounded border font-label text-label-lg',
                                'bg-light-primary border-light-primary text-light-on-primary' => $type === $key,
                                'bg-light-surface border-light-outline-variant text-light-primary hover:bg-light-surface-container-low' => $type !== $key,
                            ])
                        >{{ $label }}</a>
                    @endforeach
                </nav>

                <form action="{{ route('news.index') }}" method="GET" role="search" class="w-full md:w-80">
                    @if ($type !== '')
                        <input type="hidden" name="jenis" value="{{ $type }}">
                    @endif
                    <label for="q" class="sr-only">Cari berita atau pengumuman</label>
                    <input
                        id="q" name="q" type="search" value="{{ $search }}"
                        placeholder="Cari berita atau pengumuman..."
                        class="w-full min-h-[44px] px-gutter-md rounded border border-light-outline-variant bg-light-surface font-body text-body-md text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                    >
                </form>
            </div>

            @if ($items->isEmpty())
                <p class="font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface">
                    Data tidak ditemukan.
                    <a href="{{ route('news.index') }}" class="text-light-primary underline">Tampilkan semua</a>
                </p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                    @foreach ($items as $item)
                        @php
                            $isNews = $item instanceof \App\Models\News;
                            $url = route($isNews ? 'news.show' : 'announcements.show', $item->slug);
                        @endphp
                        <article class="flex flex-col rounded-lg border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                            @if ($isNews && $item->image_path)
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                            @endif

                            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
                                <div class="flex items-center justify-between gap-gutter-sm">
                                    <x-badge :variant="$isNews ? 'default' : 'status'">{{ $isNews ? 'Berita' : 'Pengumuman' }}</x-badge>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ \App\Support\IndonesianDate::short($item->published_at) }}</span>
                                </div>
                                <h2 class="font-title text-title-md text-light-on-surface">{{ $item->title }}</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->body, 140) }}</p>
                            </div>

                            <a href="{{ $url }}" class="flex items-center gap-gutter-xs min-h-[48px] px-gutter-lg border-t border-light-outline-variant font-label text-label-lg text-light-primary hover:underline">
                                {{ $isNews ? 'Baca Selengkapnya' : 'Lihat Pengumuman' }}
                                <x-icon name="arrow_forward" class="w-[18px] h-[18px]" />
                            </a>
                        </article>
                    @endforeach
                </div>

                <x-pagination :paginator="$items" />
            @endif
        </div>
    </section>
</x-layout>
