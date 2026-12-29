@props(['news', 'featured' => false])

<article {{ $attributes->merge(['class' => 'flex flex-col rounded-lg border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm h-full']) }}>
    @if ($featured && $news->image_path)
        <img
            src="{{ asset($news->image_path) }}"
            alt="{{ $news->title }}"
            class="w-full h-48 sm:h-56 object-cover"
        >
    @endif

    <div class="p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <header class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-secondary">{{ $news->formattedDate() }}</span>
            <h3 @class([
                'text-light-on-surface text-balance',
                'font-headline text-headline-sm' => $featured,
                'font-title text-title-md' => ! $featured,
            ])>
                <a href="{{ route('news.show', $news->slug) }}" class="hover:underline">{{ $news->title }}</a>
            </h3>
        </header>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            {{ \Illuminate\Support\Str::limit($news->body, $featured ? 180 : 120) }}
        </p>
    </div>
</article>
