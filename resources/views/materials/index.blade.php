<x-layout title="Repositori Perangkat Ajar — Portal Universitas Pendidikan" active="materials">
    {{-- Header Halaman --}}
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-gutter-lg lg:py-section-sm">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-xs lg:gap-gutter-sm">
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                Repositori Perangkat Ajar
            </h1>
            <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-prose">
                Cari dan unduh RPP, modul ajar, media pembelajaran, serta asesmen yang disusun oleh dosen Universitas Pendidikan.
            </p>
        </div>
    </section>

    {{-- Pencarian & Filter --}}
    <section
        x-data="{ filtersOpen: {{ ($filters['prodi'] !== '' || $filters['jenis'] !== '' || $filters['semester'] !== null) ? 'true' : 'false' }} }"
        class="py-gutter-md lg:py-gutter-lg bg-light-background border-b border-light-outline-variant"
    >
        <form method="GET" action="{{ route('materials.index') }}" class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-sm lg:grid lg:grid-cols-12 lg:gap-gutter-md lg:items-end">
            <div class="lg:col-span-5">
                <label for="search-input" class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm lg:text-label-lg text-light-on-surface">Cari Perangkat Ajar</span>
                    <div class="relative flex items-center">
                        <x-icon name="search" class="w-5 h-5 text-light-on-surface-variant absolute left-gutter-md pointer-events-none" />
                        <input
                            id="search-input"
                            name="q"
                            type="search"
                            value="{{ $filters['q'] }}"
                            placeholder="Cari judul perangkat ajar..."
                            class="w-full min-h-[44px] pl-11 pr-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                        >
                    </div>
                </label>
            </div>

            <button
                type="button"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                aria-controls="filter-panel"
                class="lg:hidden w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-low text-light-primary flex items-center justify-between gap-gutter-sm"
            >
                <span class="inline-flex items-center gap-gutter-sm font-label text-label-lg">
                    <x-icon name="tune" class="w-5 h-5" />
                    <span>Filter Pencarian</span>
                </span>
                <x-icon name="expand_more" class="w-5 h-5 transition-transform duration-state-change" ::class="{ 'rotate-180': filtersOpen }" />
            </button>

            <div
                id="filter-panel"
                :class="filtersOpen ? 'flex' : 'hidden'"
                class="hidden lg:contents flex-col gap-gutter-sm pt-gutter-xs lg:pt-0"
            >
                <div class="lg:col-span-3">
                    <label for="filter-prodi" class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm lg:text-label-lg text-light-on-surface">Program Studi</span>
                        <select
                            id="filter-prodi"
                            name="prodi"
                            onchange="this.form.submit()"
                            class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                        >
                            <option value="">Semua Program Studi</option>
                            @foreach ($studyPrograms as $program)
                                <option value="{{ $program->slug }}" @selected($filters['prodi'] === $program->slug)>
                                    {{ $program->name }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-jenis" class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm lg:text-label-lg text-light-on-surface">Jenis</span>
                        <select
                            id="filter-jenis"
                            name="jenis"
                            onchange="this.form.submit()"
                            class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                        >
                            <option value="">Semua Jenis</option>
                            @foreach ($types as $value => $label)
                                <option value="{{ $value }}" @selected($filters['jenis'] === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-semester" class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm lg:text-label-lg text-light-on-surface">Semester</span>
                        <select
                            id="filter-semester"
                            name="semester"
                            onchange="this.form.submit()"
                            class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none"
                        >
                            <option value="">Semua Semester</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" @selected($filters['semester'] === $i)>
                                    Semester {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </label>
                </div>

                <button
                    type="submit"
                    class="lg:hidden w-full min-h-[44px] inline-flex items-center justify-center rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-tertiary transition-colors duration-state-change ease-state-change"
                >
                    Terapkan Filter
                </button>
            </div>
        </form>
    </section>

    {{-- Daftar Kartu & Pagination --}}
    <section class="py-section-sm bg-light-background">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <p class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                    @if ($materials->total() > 0)
                        Menampilkan {{ $materials->count() }} dari {{ number_format($materials->total(), 0, ',', '.') }} perangkat ajar
                    @else
                        Menampilkan 0 perangkat ajar
                    @endif
                </p>

                @if ($hasActiveFilters)
                    <a
                        href="{{ route('materials.index') }}"
                        class="font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm"
                    >
                        Atur Ulang Filter
                    </a>
                @endif
            </div>

            @if ($materials->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md items-stretch">
                    @foreach ($materials as $material)
                        <x-material-card :material="$material" action="detail" />
                    @endforeach
                </div>

                <x-pagination :paginator="$materials" />
            @else
                <div class="p-gutter-lg lg:p-section-sm rounded-lg border border-light-outline-variant bg-light-surface-container-low text-center flex flex-col items-center gap-gutter-sm">
                    <x-icon name="search_off" class="w-9 h-9 text-light-primary" />
                    <h2 class="font-title text-title-md text-light-on-surface">Data tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                        Coba ubah kata kunci pencarian atau pilih filter program studi, jenis, dan semester lainnya.
                    </p>
                    <a
                        href="{{ route('materials.index') }}"
                        class="inline-flex items-center justify-center px-gutter-lg min-h-[44px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg mt-gutter-xs transition-colors duration-state-change ease-state-change"
                    >
                        Atur Ulang Filter
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layout>
