@props(['variant' => 'primary'])

@php
    $classes = match ($variant) {
        'status' => 'bg-light-secondary-container text-light-on-secondary-container',
        'success' => 'bg-success-container text-on-success-container',
        default => 'bg-light-primary-container text-light-on-primary-container',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm {$classes}"]) }} role="status">
    {{ $slot }}
</span>
