<x-admin.layout title="Kelola Berita" heading="Berita" subheading="Tambah, ubah, hapus, dan unggah gambar berita.">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
        <section class="lg:col-span-7 rounded-xl border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
            <div class="p-gutter-lg border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Berita</h2>
            </div>
            <div class="divide-y divide-light-outline-variant">
                @forelse ($items as $item)
                    <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                        <div class="min-w-0 flex items-start gap-gutter-sm">
                            @if ($item->imageUrl())
                                <img src="{{ $item->imageUrl() }}" alt="" class="w-16 h-16 rounded object-cover border border-light-outline-variant shrink-0">
                            @endif
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-light-on-surface">{{ $item->title }}</p>
                                <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->formattedDate() ?: 'Belum dijadwalkan terbit' }}</p>
                                <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ \Illuminate\Support\Str::limit(strip_tags($item->body), 90) }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-gutter-sm shrink-0">
                            <a href="{{ route('admin.news.edit', $item) }}" class="font-label text-label-lg text-light-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada berita.</p>
                @endforelse
            </div>
            <div class="p-gutter-lg"><x-pagination :paginator="$items" /></div>
        </section>

        <section id="form-berita" class="lg:col-span-5 p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $editingNews ? 'Ubah Berita' : 'Tambah Berita' }}</h2>
                @if ($editingNews)
                    <a href="{{ route('admin.news.create') }}" class="font-label text-label-sm text-light-primary hover:underline">Buat Baru</a>
                @endif
            </div>
            <form method="POST" action="{{ $editingNews ? route('admin.news.update', $editingNews) : route('admin.news.store') }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md" x-data="{ fileName: '' }">
                @csrf
                @if ($editingNews) @method('PUT') @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Judul Berita</span>
                    <input name="title" type="text" value="{{ old('title', $editingNews?->title) }}" required class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="title" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Slug (opsional)</span>
                    <input name="slug" type="text" value="{{ old('slug', $editingNews?->slug) }}" placeholder="otomatis-dari-judul" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="slug" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Tanggal Terbit</span>
                    <input name="published_at" type="datetime-local" value="{{ old('published_at', optional($editingNews?->published_at)->format('Y-m-d\TH:i')) }}" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <p class="font-body text-body-md text-light-on-surface-variant">Kosongkan jika belum ingin dipublikasikan.</p>
                    <x-admin.form-error field="published_at" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Isi Berita</span>
                    <textarea name="body" rows="6" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('body', $editingNews?->body) }}</textarea>
                    <x-admin.form-error field="body" />
                </label>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Gambar (JPG/PNG/WebP, maks 2 MB)</span>
                    <label class="flex flex-col items-center justify-center gap-gutter-xs p-gutter-lg rounded-lg border-2 border-dashed border-light-outline-variant bg-light-surface-container-low hover:border-light-primary cursor-pointer">
                        <x-icon name="upload_file" class="w-7 h-7 text-light-primary" />
                        <span class="font-label text-label-lg text-light-on-surface text-center" x-text="fileName || 'Pilih gambar dari komputer'">Pilih gambar dari komputer</span>
                        @if ($editingNews?->imageUrl())
                            <span class="font-body text-body-md text-light-on-surface-variant">Gambar saat ini tersedia.</span>
                        @endif
                        <input name="image" type="file" accept=".jpg,.jpeg,.png,.webp" @change="fileName = $event.target.files[0]?.name || ''" class="sr-only">
                    </label>
                    <x-admin.form-error field="image" />
                    @if ($editingNews?->image_path)
                        <label class="inline-flex items-center gap-gutter-sm min-h-[44px]">
                            <input type="checkbox" name="remove_image" value="1" class="w-5 h-5 rounded border-light-outline-variant text-light-primary">
                            <span class="font-body text-body-md text-light-on-surface">Hapus gambar saat ini</span>
                        </label>
                    @endif
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg">
                    <x-icon name="save" class="w-5 h-5" />
                    Simpan Berita
                </button>
            </form>
        </section>
    </div>
</x-admin.layout>
