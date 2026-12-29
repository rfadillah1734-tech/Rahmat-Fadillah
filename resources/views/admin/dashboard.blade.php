<x-admin.layout title="Dashboard Admin" heading="Ringkasan Portal" subheading="Kelola konten publik dan repositori perangkat ajar.">
    <section aria-label="Ringkasan Statistik" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
        <x-admin.stat-card label="Total Perangkat Ajar" :value="number_format($stats['totalMaterials'], 0, ',', '.')" note="Termasuk terbit dan draf" />
        <x-admin.stat-card label="Total Unduhan" :value="number_format($stats['totalDownloads'], 0, ',', '.')" note="Akumulasi seluruh berkas" />
        <x-admin.stat-card label="Program Studi" :value="number_format($stats['studyPrograms'], 0, ',', '.')" note="Data prodi aktif" />
        <x-admin.stat-card label="Draf Perangkat Ajar" :value="number_format($stats['drafts'], 0, ',', '.')" note="Belum dipublikasikan" tone="secondary" />
        <x-admin.stat-card label="Berita" :value="number_format($stats['news'], 0, ',', '.')" note="Total berita" />
        <x-admin.stat-card label="Pengumuman" :value="number_format($stats['announcements'], 0, ',', '.')" note="Total pengumuman" />
        <x-admin.stat-card label="Fasilitas" :value="number_format($stats['facilities'], 0, ',', '.')" note="Data fasilitas kampus" />
    </section>

    <section class="rounded-xl border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
        <div class="p-gutter-lg border-b border-light-outline-variant flex items-center justify-between gap-gutter-sm">
            <div>
                <h2 class="font-headline text-headline-sm text-light-on-surface">Perangkat Ajar Terbaru</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Akses cepat untuk mengelola repositori.</p>
            </div>
            <a href="{{ route('admin.materials.index') }}" class="font-label text-label-lg text-light-primary hover:underline">Kelola Semua</a>
        </div>
        <div class="divide-y divide-light-outline-variant">
            @forelse ($materials as $material)
                <div class="p-gutter-md flex items-center justify-between gap-gutter-md">
                    <div class="min-w-0">
                        <p class="font-title text-title-md text-light-on-surface truncate">{{ $material->title }}</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $material->author }} · {{ $material->studyProgram?->name }}</p>
                    </div>
                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <x-badge :variant="$material->is_published ? 'success' : 'status'">{{ $material->is_published ? 'Terbit' : 'Draf' }}</x-badge>
                        <a href="{{ route('admin.materials.edit', $material) }}" class="font-label text-label-lg text-light-primary hover:underline">Ubah</a>
                    </div>
                </div>
            @empty
                <p class="p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada perangkat ajar.</p>
            @endforelse
        </div>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
        @foreach ([
            ['title' => 'Perangkat Ajar', 'desc' => 'Tambah, ubah, hapus, dan unggah berkas.', 'route' => route('admin.materials.index'), 'icon' => 'folder_open'],
            ['title' => 'Berita', 'desc' => 'Kelola berita kampus dan gambar.', 'route' => route('admin.news.index'), 'icon' => 'newspaper'],
            ['title' => 'Pengumuman', 'desc' => 'Kelola informasi resmi kampus.', 'route' => route('admin.announcements.index'), 'icon' => 'campaign'],
            ['title' => 'Program Studi', 'desc' => 'Kelola data program studi.', 'route' => route('admin.study-programs.index'), 'icon' => 'school'],
            ['title' => 'Fasilitas', 'desc' => 'Kelola fasilitas dan gambarnya.', 'route' => route('admin.facilities.index'), 'icon' => 'apartment'],
            ['title' => 'Sambutan & Visi-Misi', 'desc' => 'Ubah sambutan rektor dan visi-misi.', 'route' => route('admin.settings.edit'), 'icon' => 'edit_note'],
        ] as $card)
            <a href="{{ $card['route'] }}" class="p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm hover:border-light-primary transition-colors flex flex-col gap-gutter-sm">
                <div class="w-10 h-10 rounded bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                    <x-icon :name="$card['icon']" class="w-5 h-5" />
                </div>
                <div>
                    <h3 class="font-title text-title-md text-light-on-surface">{{ $card['title'] }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $card['desc'] }}</p>
                </div>
            </a>
        @endforeach
    </section>
</x-admin.layout>
