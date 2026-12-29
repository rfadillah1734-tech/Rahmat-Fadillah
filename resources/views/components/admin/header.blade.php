@php
    $user = $user ?? auth()->user();
    $nav = $nav ?? [
        ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Perangkat Ajar', 'href' => route('admin.materials.index'), 'active' => request()->routeIs('admin.materials.*')],
        ['label' => 'Berita', 'href' => route('admin.news.index'), 'active' => request()->routeIs('admin.news.*')],
        ['label' => 'Pengumuman', 'href' => route('admin.announcements.index'), 'active' => request()->routeIs('admin.announcements.*')],
        ['label' => 'Program Studi', 'href' => route('admin.study-programs.index'), 'active' => request()->routeIs('admin.study-programs.*')],
        ['label' => 'Fasilitas', 'href' => route('admin.facilities.index'), 'active' => request()->routeIs('admin.facilities.*')],
        ['label' => 'Pengaturan', 'href' => route('admin.settings.edit'), 'active' => request()->routeIs('admin.settings.*')],
    ];
@endphp

<header
    x-data="{ open: false }"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-40 bg-light-primary text-light-on-primary border-b border-light-tertiary"
>
    <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop min-h-16 py-2 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm min-w-0">
            <a href="{{ route('admin.dashboard') }}" class="w-9 h-9 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0" aria-label="Dashboard admin">
                <x-icon name="school" class="w-5 h-5" />
            </a>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-md text-light-on-primary leading-tight">Dashboard Admin</span>
                <span class="font-label text-label-sm text-light-on-primary/90 truncate">Universitas Pendidikan</span>
            </div>
        </div>

        <nav class="hidden xl:flex items-center gap-1 shrink-0" aria-label="Menu Admin">
            @foreach ($nav as $item)
                <a
                    href="{{ $item['href'] }}"
                    @class([
                        'px-3 min-h-[40px] inline-flex items-center rounded font-label text-label-sm transition-colors duration-state-change',
                        'bg-light-secondary-container text-light-on-secondary-container' => $item['active'],
                        'text-light-on-primary hover:bg-light-tertiary' => ! $item['active'],
                    ])
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden xl:flex items-center gap-gutter-sm shrink-0">
            <span class="font-body text-body-md text-light-on-primary max-w-[180px] truncate">{{ $user->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs min-h-[40px] rounded border border-light-primary-container/40 text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary-container font-label text-label-sm transition-colors duration-state-change"
                >
                    <x-icon name="logout" class="w-[18px] h-[18px]" />
                    Keluar
                </button>
            </form>
        </div>

        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="admin-mobile-drawer"
            :aria-label="open ? 'Tutup menu admin' : 'Buka menu admin'"
            class="xl:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-primary-container/40 text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary-container shrink-0"
        >
            <x-icon x-show="!open" name="menu" class="w-[22px] h-[22px]" />
            <x-icon x-show="open" x-cloak name="close" class="w-[22px] h-[22px]" />
        </button>
    </div>

    <nav
        id="admin-mobile-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-surface-exit duration-surface-exit"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        aria-label="Menu Admin Mobile"
        class="xl:hidden px-page-mobile py-gutter-md bg-light-surface border-t border-light-outline-variant flex flex-col gap-gutter-xs"
    >
        @foreach ($nav as $item)
            <a
                href="{{ $item['href'] }}"
                @click="open = false"
                @class([
                    'min-h-[44px] px-gutter-sm flex items-center rounded font-label text-label-lg',
                    'bg-light-primary-container text-light-on-primary-container' => $item['active'],
                    'text-light-on-surface-variant hover:bg-light-surface-container-low' => ! $item['active'],
                ])
            >{{ $item['label'] }}</a>
        @endforeach
        <p class="min-h-[44px] px-gutter-sm flex items-center font-body text-body-md text-light-on-surface-variant border-t border-light-outline-variant mt-gutter-xs pt-gutter-sm">
            {{ $user->name }} ({{ $user->email }})
        </p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-gutter-xs min-h-[44px] rounded bg-light-error-container text-light-on-error-container font-label text-label-lg"
            >
                <x-icon name="logout" class="w-[18px] h-[18px]" />
                Keluar
            </button>
        </form>
    </nav>
</header>
