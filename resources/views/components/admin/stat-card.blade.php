@props([
    'label',
    'value',
    'note' => '',
    'tone' => 'primary',
])

@php
    $valueTone = $tone === 'secondary' ? 'text-light-secondary' : 'text-light-primary';
@endphp

<div class="p-gutter-md lg:p-gutter-lg rounded-lg lg:rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-wrap items-center justify-between lg:flex-col lg:items-start gap-gutter-xs">
    <span class="order-1 font-label text-label-sm lg:text-label-lg text-light-on-surface-variant">{{ $label }}</span>
    <span class="order-2 lg:order-2 font-headline text-headline-md lg:text-headline-lg {{ $valueTone }} tabular-nums">{{ $value }}</span>
    @if ($note !== '')
        <span class="order-3 hidden lg:block font-body text-body-md text-light-on-surface-variant">{{ $note }}</span>
    @endif
</div>
