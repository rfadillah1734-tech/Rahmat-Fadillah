@props(['program', 'highlight' => true])

<a
    href="{{ route('materials.index', ['prodi' => $program->slug]) }}"
    {{ $attributes->merge(['class' => 'h-full flex flex-col justify-between gap-gutter-md p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-low hover:border-light-primary hover:bg-light-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change']) }}
>
    <div class="flex flex-col gap-gutter-sm">
        <x-badge :variant="$highlight ? 'status' : 'primary'" class="self-start">
            Jenjang {{ $program->level }}
        </x-badge>
        <h3 class="font-title text-title-md text-light-on-surface">{{ $program->name }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
    </div>
    <span class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary">
        <span>Detail Prodi</span>
        <x-icon name="arrow_forward" class="w-[18px] h-[18px]" />
    </span>
</a>
