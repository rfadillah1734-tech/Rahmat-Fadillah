<x-admin.layout title="Kelola Pengumuman" heading="Pengumuman" subheading="Tambah, ubah, dan hapus pengumuman kampus.">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
        <section class="lg:col-span-7 rounded-xl border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
            <div class="p-gutter-lg border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Pengumuman</h2>
            </div>
            <div class="divide-y divide-light-outline-variant">
                @forelse ($items as $item)
                    <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                        <div class="min-w-0">
                            <p class="font-title text-title-md text-light-on-surface">{{ $item->title }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->formattedShortDate() ?: 'Belum dijadwalkan terbit' }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ \Illuminate\Support\Str::limit(strip_tags($item->body), 110) }}</p>
                        </div>
                        <div class="flex items-center gap-gutter-sm shrink-0">
                            <a href="{{ route('admin.announcements.edit', $item) }}" class="font-label text-label-lg text-light-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</p>
                @endforelse
            </div>
            <div class="p-gutter-lg"><x-pagination :paginator="$items" /></div>
        </section>

        <section id="form-pengumuman" class="lg:col-span-5 p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $editingAnnouncement ? 'Ubah Pengumuman' : 'Tambah Pengumuman' }}</h2>
                @if ($editingAnnouncement)
                    <a href="{{ route('admin.announcements.create') }}" class="font-label text-label-sm text-light-primary hover:underline">Buat Baru</a>
                @endif
            </div>
            <form method="POST" action="{{ $editingAnnouncement ? route('admin.announcements.update', $editingAnnouncement) : route('admin.announcements.store') }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editingAnnouncement) @method('PUT') @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Judul Pengumuman</span>
                    <input name="title" type="text" value="{{ old('title', $editingAnnouncement?->title) }}" required class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="title" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Slug (opsional)</span>
                    <input name="slug" type="text" value="{{ old('slug', $editingAnnouncement?->slug) }}" placeholder="otomatis-dari-judul" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="slug" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Tanggal Terbit</span>
                    <input name="published_at" type="datetime-local" value="{{ old('published_at', optional($editingAnnouncement?->published_at)->format('Y-m-d\TH:i')) }}" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <p class="font-body text-body-md text-light-on-surface-variant">Kosongkan jika belum ingin dipublikasikan.</p>
                    <x-admin.form-error field="published_at" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Isi Pengumuman</span>
                    <textarea name="body" rows="6" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('body', $editingAnnouncement?->body) }}</textarea>
                    <x-admin.form-error field="body" />
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg">
                    <x-icon name="save" class="w-5 h-5" />
                    Simpan Pengumuman
                </button>
            </form>
        </section>
    </div>
</x-admin.layout>
