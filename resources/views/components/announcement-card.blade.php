@props(['announcement', 'highlight' => false])

<a
    href="{{ route('announcements.show', $announcement->slug) }}"
    {{ $attributes->merge(['class' => 'flex flex-col gap-gutter-xs p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface hover:border-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change']) }}
>
    <div class="flex items-center justify-between gap-gutter-sm">
        @if ($highlight)
            <x-badge variant="status">Terbaru</x-badge>
        @else
            <span class="font-label text-label-sm text-light-primary">Pengumuman</span>
        @endif
        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums shrink-0">{{ $announcement->formattedShortDate() }}</span>
    </div>
    <h3 class="font-title text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
    <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($announcement->body, 120) }}</p>
</a>
