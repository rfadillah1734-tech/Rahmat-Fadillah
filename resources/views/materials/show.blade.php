<x-layout :title="$material->title.' — Repositori Perangkat Ajar'" active="materials">
    <section
        x-data="{
            downloads: {{ $material->download_count }},
            downloaded: false,
            formatNumber(n) {
                return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
        }"
        class="py-gutter-lg lg:py-section-sm"
    >
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop flex flex-col gap-gutter-lg">
            <div>
                <a
                    href="{{ route('materials.index') }}"
                    class="inline-flex items-center gap-gutter-xs min-h-[36px] font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm"
                >
                    <x-icon name="arrow_back" class="w-[18px] h-[18px]" />
                    <span>Kembali ke Repositori Perangkat Ajar</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
                {{-- Konten Utama --}}
                <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm pb-gutter-lg border-b border-light-outline-variant">
                        <div class="flex flex-wrap items-center gap-gutter-sm">
                            <x-badge variant="primary">{{ $material->typeLabel() }}</x-badge>
                            <x-badge variant="status">{{ $material->fileExtension() }} • {{ $material->formattedFileSize() }}</x-badge>
                        </div>

                        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                            {{ $material->title }}
                        </h1>

                        <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant">
                            Disusun oleh <strong class="font-semibold text-light-on-surface">{{ $material->author }}</strong> • {{ $material->studyProgram?->name }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Deskripsi Perangkat Ajar</h2>
                        <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                            {{ $material->description ?: 'Belum ada deskripsi untuk perangkat ajar ini.' }}
                        </p>
                    </div>
                </div>

                {{-- Metadata & Tombol Unduh --}}
                <aside class="lg:col-span-4 flex flex-col gap-gutter-md p-gutter-md lg:p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface-container-low lg:bg-light-surface shadow-sm">
                    <div class="flex items-center gap-gutter-sm">
                        <div class="w-9 h-9 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                            <x-icon name="description" class="w-5 h-5" />
                        </div>
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Informasi Berkas</h2>
                    </div>

                    <dl class="flex flex-col divide-y divide-light-outline-variant">
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Penulis</dt>
                            <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $material->author }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Program Studi</dt>
                            <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $material->studyProgram?->name }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Jenis</dt>
                            <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $material->typeLabel() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Semester</dt>
                            <dd class="font-label text-label-lg text-light-on-surface tabular-nums">Semester {{ $material->semester }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Ukuran Berkas</dt>
                            <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $material->fileExtension() }} • {{ $material->formattedFileSize() }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-gutter-sm py-gutter-sm">
                            <dt class="font-body text-body-md text-light-on-surface-variant">Jumlah Unduhan</dt>
                            <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums">
                                <span x-text="formatNumber(downloads) + ' unduhan'">{{ $material->formattedDownloadCount() }}</span>
                            </dd>
                        </div>
                    </dl>

                    <a
                        href="{{ route('materials.download', $material->slug) }}"
                        @click="if (!downloaded) { downloads++; downloaded = true; }"
                        class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change"
                    >
                        <x-icon name="download" class="w-5 h-5" />
                        <span class="font-label text-label-lg">Unduh Perangkat Ajar</span>
                    </a>

                    <p
                        x-show="downloaded"
                        x-cloak
                        role="status"
                        class="p-gutter-sm rounded bg-success-container text-on-success-container font-body text-body-md text-center"
                    >
                        Berkas {{ $material->fileExtension() }} ({{ $material->formattedFileSize() }}) sedang diunduh.
                    </p>
                </aside>
            </div>
        </div>
    </section>
</x-layout>
