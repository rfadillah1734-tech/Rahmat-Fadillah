@props(['facility', 'icon' => 'local_library'])

<div {{ $attributes->merge(['class' => 'flex items-start gap-gutter-md p-gutter-md rounded-lg bg-light-surface border border-light-outline-variant']) }}>
    <div class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
        <x-icon :name="$icon" class="w-[22px] h-[22px]" />
    </div>
    <div class="min-w-0">
        <h3 class="font-title text-title-md text-light-on-surface">{{ $facility->name }}</h3>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
    </div>
</div>
