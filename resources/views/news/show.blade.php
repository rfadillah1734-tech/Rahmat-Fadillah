<x-layout :title="$item->title.' — Portal Universitas Pendidikan'" active="news">
    <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop py-section-sm grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <article class="lg:col-span-8 flex flex-col gap-gutter-md min-w-0">
            <a href="{{ route('news.index') }}" class="self-start inline-flex items-center min-h-[44px] font-label text-label-lg text-light-primary hover:underline">
                &larr; Kembali ke Daftar Berita &amp; Pengumuman
            </a>

            <div class="flex items-center gap-gutter-sm">
                <x-badge>{{ $label }}</x-badge>
                <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ \App\Support\IndonesianDate::full($item->published_at) }}</span>
            </div>

            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">{{ $item->title }}</h1>

            @if ($item instanceof \App\Models\News && $item->imageUrl())
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="w-full aspect-video object-cover rounded-xl border border-light-outline-variant">
            @endif

            <div class="font-body text-body-md lg:text-body-lg text-light-on-surface max-w-prose whitespace-pre-line break-words">{{ $item->body }}</div>
        </article>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-md p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-low">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Pengumuman Terbaru</h2>
            @forelse ($latestAnnouncements as $announcement)
                <a href="{{ route('announcements.show', $announcement->slug) }}" class="flex flex-col gap-gutter-xs pb-gutter-sm border-b border-light-outline-variant last:border-0 hover:underline">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $announcement->formattedShortDate() }}</span>
                    <span class="font-title text-title-md text-light-on-surface">{{ $announcement->title }}</span>
                </a>
            @empty
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman lain.</p>
            @endforelse
        </aside>
    </div>
</x-layout>
