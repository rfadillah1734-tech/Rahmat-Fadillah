@props(['material'])

<article {{ $attributes->merge(['class' => 'h-full flex flex-col justify-between gap-gutter-md p-gutter-md sm:p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface shadow-sm']) }}>
    <div class="flex flex-col gap-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-xs">
            <x-badge variant="primary">{{ $material->typeLabel() }} • {{ $material->fileExtension() }}</x-badge>
            <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums shrink-0">Semester {{ $material->semester }}</span>
        </div>
        <h3 class="font-title text-title-md text-light-on-surface text-balance">{{ $material->title }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">
            {{ $material->author }} • {{ $material->studyProgram?->name }}
        </p>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
            {{ $material->fileExtension() }} {{ $material->formattedFileSize() }} • {{ $material->formattedDownloadCount() }}
        </span>
        <a
            href="#repositori"
            class="inline-flex items-center gap-gutter-xs min-h-[36px] font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm"
        >
            <span>Unduh</span>
            <x-icon name="download" class="w-[18px] h-[18px]" />
        </a>
    </div>
</article>
