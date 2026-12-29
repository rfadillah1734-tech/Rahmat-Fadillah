@php
    $missionIcons = ['menu_book', 'science', 'diversity_3', 'verified_user'];
    $facilityIcons = ['local_library', 'co_present', 'video_camera_front'];
    $featuredNews = $news->first();
    $secondaryNews = $news->slice(1);
    $featuredFacility = $facilities->firstWhere('image_path', '!=', null) ?? $facilities->first();
@endphp

<x-layout title="Beranda — Portal Universitas Pendidikan" active="home">
    {{-- Hero Section --}}
    <section id="beranda" class="bg-light-primary text-light-on-primary py-section-sm lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md lg:gap-gutter-lg">
                <x-badge variant="status" class="self-start gap-gutter-xs">
                    <x-icon name="verified" class="w-4 h-4 shrink-0" />
                    <span>Portal Resmi • Tahun Akademik 2026/2027</span>
                </x-badge>

                <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    Mencetak Pendidik Unggul &amp; Inovatif
                </h1>

                <p class="font-body text-body-md lg:text-body-lg text-light-on-primary max-w-prose text-pretty">
                    Portal resmi Universitas Pendidikan menyediakan informasi akademik terkini, profil program studi, serta repositori perangkat ajar terbuka bagi dosen, mahasiswa, dan masyarakat.
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-gutter-sm sm:gap-gutter-md pt-gutter-xs">
                    <a
                        href="{{ route('materials.index') }}"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-secondary-container text-light-on-secondary-container hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-on-primary focus-visible:ring-offset-2 focus-visible:ring-offset-light-primary transition-opacity duration-state-change ease-state-change"
                    >
                        <x-icon name="folder_open" class="w-5 h-5" />
                        <span class="font-label text-label-lg">Jelajahi Repositori Ajar</span>
                    </a>
                    <a
                        href="#program-studi"
                        class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded border border-light-primary-container/40 text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-secondary-container transition-colors duration-state-change ease-state-change"
                    >
                        <span class="font-label text-label-lg">Lihat Program Studi</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-xl overflow-hidden border border-light-primary-container/30 shadow-sm">
                    <img
                        src="{{ asset('images/hero-campus.jpg') }}"
                        alt="Gedung utama kampus Universitas Pendidikan di pagi hari"
                        class="w-full aspect-video object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Rektor --}}
    @if ($sambutan !== '')
        <section class="py-section-sm lg:py-section-lg bg-light-background border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
                <div class="lg:col-span-4 hidden lg:block">
                    <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface-container-low">
                        <img
                            src="{{ asset('images/rektor-portrait.jpg') }}"
                            alt="Prof. Dr. Hendra Wijaya, M.Pd., Rektor Universitas Pendidikan"
                            class="w-full aspect-square object-cover"
                        >
                    </div>
                </div>

                <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                    <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Sambutan Rektor</span>

                    <div class="flex items-center gap-gutter-md lg:hidden">
                        <img
                            src="{{ asset('images/rektor-portrait.jpg') }}"
                            alt="Prof. Dr. Hendra Wijaya, M.Pd., Rektor Universitas Pendidikan"
                            class="w-16 h-16 rounded-lg object-cover border border-light-outline-variant shrink-0"
                        >
                        <div>
                            <p class="font-title text-title-md text-light-on-surface">Prof. Dr. Hendra Wijaya, M.Pd.</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">Rektor Universitas Pendidikan</p>
                        </div>
                    </div>

                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                        Memperluas Akses Ilmu Pengetahuan dan Kolaborasi Pendidikan
                    </h2>

                    <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                        &ldquo;{{ $sambutan }}&rdquo;
                    </p>

                    <div class="hidden lg:block pt-gutter-xs">
                        <p class="font-title text-title-md text-light-on-surface">Prof. Dr. Hendra Wijaya, M.Pd.</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">Rektor Universitas Pendidikan</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Berita & Pengumuman --}}
    <section id="berita-pengumuman" class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita Terkini</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kabar kegiatan akademik, riset, dan kemahasiswaan terbaru.</p>
                    </div>
                    <a href="{{ route('news.index', ['jenis' => 'berita']) }}" class="font-label text-label-lg text-light-primary hover:underline shrink-0">Semua Berita</a>
                </div>

                @if ($featuredNews)
                    <x-news-card :news="$featuredNews" :featured="true" />
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface">
                        Belum ada berita yang dipublikasikan.
                    </p>
                @endif

                @if ($secondaryNews->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md items-stretch">
                        @foreach ($secondaryNews as $item)
                            <x-news-card :news="$item" />
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
                <div class="flex items-end justify-between gap-gutter-md">
                    <div>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Pengumuman</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Informasi resmi kalender dan administrasi kampus.</p>
                    </div>
                    <a href="{{ route('news.index', ['jenis' => 'pengumuman']) }}" class="font-label text-label-lg text-light-primary hover:underline shrink-0">Arsip</a>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($announcements as $announcement)
                        <x-announcement-card :announcement="$announcement" :highlight="$loop->first" />
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface">
                            Belum ada pengumuman terbaru.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    @if ($visi !== '' || count($missions) > 0)
        <section class="py-section-sm lg:py-section-lg bg-light-background border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl">
                <div class="lg:col-span-5 flex flex-col justify-center gap-gutter-md p-gutter-lg lg:p-gutter-xl rounded-xl bg-light-primary text-light-on-primary">
                    <span class="font-label text-label-sm text-light-secondary-container uppercase tracking-wider">Visi Universitas</span>
                    <h2 class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary text-balance">
                        {{ $visi }}
                    </h2>
                </div>

                <div class="lg:col-span-7 flex flex-col justify-center gap-gutter-md">
                    <span class="font-label text-label-sm text-light-secondary uppercase tracking-wider">Misi Strategis</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                        @foreach ($missions as $index => $mission)
                            <div class="p-gutter-md lg:p-gutter-lg rounded-lg bg-light-surface-container-low flex flex-col gap-gutter-xs">
                                <x-icon :name="$missionIcons[$index % count($missionIcons)]" class="w-6 h-6 text-light-primary" />
                                <h3 class="font-title text-title-md text-light-on-surface">{{ $mission['title'] }}</h3>
                                @if ($mission['description'] !== '')
                                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $mission['description'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Program Studi --}}
    <section id="program-studi" class="py-section-sm lg:py-section-lg bg-light-background">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-lg">
            <div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Program Studi Unggulan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Pilihan program sarjana kependidikan untuk mencetak tenaga pendidik profesional.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md items-stretch">
                @forelse ($studyPrograms as $program)
                    <x-study-program-card :program="$program" :highlight="$loop->index !== 2" />
                @empty
                    <p class="sm:col-span-2 lg:col-span-4 font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-low">
                        Data program studi belum tersedia.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Fasilitas Kampus --}}
    <section id="fasilitas" class="py-section-sm lg:py-section-lg bg-light-surface-container-low">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
            <div class="lg:col-span-6">
                @if ($featuredFacility?->image_path)
                    <div class="rounded-xl overflow-hidden border border-light-outline-variant bg-light-surface shadow-sm">
                        <img
                            src="{{ asset($featuredFacility->image_path) }}"
                            alt="{{ $featuredFacility->name }}"
                            class="w-full aspect-video object-cover"
                        >
                    </div>
                @endif
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Fasilitas Pendukung Belajar</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Sarana modern untuk menunjang praktik mengajar, riset pendidikan, dan kolaborasi mahasiswa.</p>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    @forelse ($facilities as $index => $facility)
                        <x-facility-card :facility="$facility" :icon="$facilityIcons[$index % count($facilityIcons)]" />
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface">
                            Data fasilitas belum tersedia.
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- Perangkat Ajar Terbaru --}}
    <section id="repositori" class="py-section-sm lg:py-section-lg bg-light-background">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-lg">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Perangkat Ajar Terbaru</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Unduh RPP, modul ajar, media, dan asesmen terkurasi dari repositori kampus.</p>
                </div>

                <a
                    href="{{ route('materials.index') }}"
                    class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[44px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change shrink-0 self-start sm:self-auto"
                >
                    <span class="font-label text-label-lg">Buka Semua Repositori</span>
                    <x-icon name="arrow_forward" class="w-[18px] h-[18px]" />
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                @forelse ($latestMaterials as $material)
                    <x-material-card :material="$material" />
                @empty
                    <p class="md:col-span-2 lg:col-span-3 font-body text-body-md text-light-on-surface-variant p-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-low">
                        Belum ada perangkat ajar yang dipublikasikan.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
</x-layout>
