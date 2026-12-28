@props(['active' => 'home'])

@php
    $navItems = [
        ['key' => 'home', 'label' => 'Beranda', 'href' => route('home')],
        ['key' => 'study-programs', 'label' => 'Program Studi', 'href' => route('home').'#program-studi'],
        ['key' => 'materials', 'label' => 'Repositori Ajar', 'href' => route('home').'#repositori'],
        ['key' => 'news', 'label' => 'Berita & Pengumuman', 'href' => route('home').'#berita-pengumuman'],
        ['key' => 'facilities', 'label' => 'Fasilitas', 'href' => route('home').'#fasilitas'],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 bg-light-surface border-b border-light-outline-variant"
>
    <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop h-16 lg:h-20 flex items-center justify-between gap-gutter-sm lg:gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm min-w-0 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded">
            <div class="w-9 h-9 lg:w-10 lg:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <x-icon name="school" class="w-5 h-5 lg:w-6 lg:h-6" />
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-primary leading-tight truncate">Universitas Pendidikan</span>
                <span class="font-label text-label-sm text-light-on-surface-variant lg:hidden">Portal Akademik</span>
                <span class="font-label text-label-sm text-light-on-surface-variant hidden lg:inline">Portal Akademik &amp; Repositori</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                @php
                    $isActive = $active === $item['key'];
                @endphp
                <a
                    href="{{ $item['href'] }}"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'font-label text-label-lg transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm',
                        'text-light-primary border-b-2 border-accent py-gutter-xs' => $isActive,
                        'text-light-on-surface-variant hover:text-light-primary py-gutter-xs' => ! $isActive,
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-gutter-sm shrink-0">
            <a
                href="{{ route('home') }}#login-admin"
                class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-[40px] rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change"
            >
                <x-icon name="admin_panel_settings" class="w-[18px] h-[18px]" />
                <span class="font-label text-label-lg">Masuk Admin</span>
            </a>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-drawer"
            :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
            class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary shrink-0 transition-colors duration-state-change ease-state-change"
        >
            <x-icon x-show="!open" name="menu" class="w-[22px] h-[22px]" />
            <x-icon x-show="open" x-cloak name="close" class="w-[22px] h-[22px]" />
        </button>
    </div>

    <nav
        id="mobile-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-exit duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        aria-label="Menu Mobile"
        class="lg:hidden px-page-mobile py-gutter-md bg-light-surface border-t border-light-outline-variant flex flex-col gap-gutter-xs"
    >
        @foreach ($navItems as $item)
            @php
                $isActive = $active === $item['key'];
            @endphp
            <a
                href="{{ $item['href'] }}"
                @click="open = false"
                @if ($isActive) aria-current="page" @endif
                @class([
                    'min-h-[44px] flex items-center font-label text-label-lg rounded px-gutter-sm transition-colors duration-state-change ease-state-change',
                    'text-light-primary bg-light-surface-container-low' => $isActive,
                    'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' => ! $isActive,
                ])
            >
                {{ $item['label'] }}
            </a>
        @endforeach

        <a
            href="{{ route('home') }}#login-admin"
            @click="open = false"
            class="inline-flex items-center justify-center gap-gutter-xs min-h-[44px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg mt-gutter-xs transition-colors duration-state-change ease-state-change"
        >
            <x-icon name="admin_panel_settings" class="w-[18px] h-[18px]" />
            <span>Masuk Admin</span>
        </a>
    </nav>
</header>
