@props(['materials'])

<section id="daftar-perangkat" class="rounded-xl border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
    <div class="p-gutter-lg border-b border-light-outline-variant">
        <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Perangkat Ajar</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">Kelola berkas yang tampil di repositori publik.</p>
    </div>

    @if ($materials->count() > 0)
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface">Judul &amp; Penulis</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface">Prodi &amp; Jenis Berkas</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface">Status</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface">Unduhan</th>
                        <th class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @foreach ($materials as $material)
                        <tr>
                            <td class="px-gutter-md py-gutter-md">
                                <p class="font-title text-title-md text-light-on-surface">{{ $material->title }}</p>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $material->author }}</p>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <p class="font-body text-body-md text-light-on-surface">{{ $material->studyProgram?->name }}</p>
                                <span class="font-mono text-mono-sm text-light-primary">
                                    {{ $material->fileExtension() }} • {{ $material->typeLabel() }} • Sem {{ $material->semester }}
                                </span>
                            </td>
                            <td class="px-gutter-md py-gutter-md">
                                <x-badge :variant="$material->is_published ? 'success' : 'status'">
                                    {{ $material->is_published ? 'Terbit' : 'Draf' }}
                                </x-badge>
                            </td>
                            <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface tabular-nums">
                                {{ number_format($material->download_count, 0, ',', '.') }}
                            </td>
                            <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                                <a
                                    href="{{ route('admin.materials.edit', $material) }}"
                                    class="font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm mr-gutter-sm"
                                >
                                    Ubah
                                </a>
                                <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" onsubmit="return confirm('Hapus perangkat ajar ini?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="font-label text-label-lg text-light-error hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-error rounded-sm"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="lg:hidden flex flex-col divide-y divide-light-outline-variant">
            @foreach ($materials as $material)
                <div class="p-gutter-md flex flex-col gap-gutter-xs">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-xs">
                        <x-badge variant="primary">
                            {{ $material->typeLabel() }} • {{ $material->fileExtension() }}
                        </x-badge>
                        <span class="font-mono text-mono-sm text-light-on-surface tabular-nums">
                            {{ $material->formattedDownloadCount() }}
                        </span>
                    </div>
                    <p class="font-title text-title-md text-light-on-surface">{{ $material->title }}</p>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        {{ $material->author }} • {{ $material->studyProgram?->name }} • Sem {{ $material->semester }}
                    </p>
                    <div>
                        <x-badge :variant="$material->is_published ? 'success' : 'status'">
                            {{ $material->is_published ? 'Terbit' : 'Draf' }}
                        </x-badge>
                    </div>
                    <div class="flex items-center gap-gutter-sm pt-gutter-xs border-t border-light-outline-variant">
                        <a
                            href="{{ route('admin.materials.edit', $material) }}"
                            class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-[44px] rounded border border-light-outline-variant bg-light-surface text-light-primary font-label text-label-lg"
                        >
                            <x-icon name="edit" class="w-4 h-4" />
                            Ubah
                        </a>
                        <form method="POST" action="{{ route('admin.materials.destroy', $material) }}" onsubmit="return confirm('Hapus perangkat ajar ini?');">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md min-h-[44px] rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-label text-label-lg"
                            >
                                <x-icon name="delete" class="w-4 h-4" />
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="p-gutter-lg">
            <x-pagination :paginator="$materials" />
        </div>
    @else
        <div class="p-gutter-lg text-center flex flex-col items-center gap-gutter-sm">
            <x-icon name="search_off" class="w-9 h-9 text-light-primary" />
            <h3 class="font-title text-title-md text-light-on-surface">Data tidak ditemukan</h3>
            <p class="font-body text-body-md text-light-on-surface-variant">
                Belum ada perangkat ajar. Tambahkan berkas pertama melalui formulir di samping.
            </p>
        </div>
    @endif
</section>
