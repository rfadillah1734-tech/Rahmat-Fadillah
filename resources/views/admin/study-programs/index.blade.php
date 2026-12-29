<x-admin.layout title="Kelola Program Studi" heading="Program Studi" subheading="Tambah, ubah, dan hapus data program studi.">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
        <section class="lg:col-span-7 rounded-xl border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
            <div class="p-gutter-lg border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Daftar Program Studi</h2>
            </div>
            <div class="divide-y divide-light-outline-variant">
                @forelse ($items as $item)
                    <div class="p-gutter-md flex items-start justify-between gap-gutter-md">
                        <div class="min-w-0">
                            <p class="font-title text-title-md text-light-on-surface">{{ $item->name }}</p>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->level }} · {{ $item->teaching_materials_count }} perangkat ajar</p>
                            <p class="font-body text-body-md text-light-on-surface-variant mt-1">{{ \Illuminate\Support\Str::limit($item->description, 110) }}</p>
                        </div>
                        <div class="flex items-center gap-gutter-sm shrink-0">
                            <a href="{{ route('admin.study-programs.edit', $item) }}" class="font-label text-label-lg text-light-primary hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.study-programs.destroy', $item) }}" onsubmit="return confirm('Hapus program studi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada program studi.</p>
                @endforelse
            </div>
            <div class="p-gutter-lg"><x-pagination :paginator="$items" /></div>
        </section>

        <section id="form-prodi" class="lg:col-span-5 p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $editingProgram ? 'Ubah Program Studi' : 'Tambah Program Studi' }}</h2>
                @if ($editingProgram)
                    <a href="{{ route('admin.study-programs.create') }}" class="font-label text-label-sm text-light-primary hover:underline">Buat Baru</a>
                @endif
            </div>
            <form method="POST" action="{{ $editingProgram ? route('admin.study-programs.update', $editingProgram) : route('admin.study-programs.store') }}" class="flex flex-col gap-gutter-md">
                @csrf
                @if ($editingProgram) @method('PUT') @endif

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Nama Program Studi</span>
                    <input name="name" type="text" value="{{ old('name', $editingProgram?->name) }}" required class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="name" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Slug (opsional)</span>
                    <input name="slug" type="text" value="{{ old('slug', $editingProgram?->slug) }}" placeholder="otomatis-dari-nama" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="slug" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Jenjang</span>
                    <input name="level" type="text" value="{{ old('level', $editingProgram?->level ?? 'S1') }}" placeholder="Contoh: S1" required class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">
                    <x-admin.form-error field="level" />
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Deskripsi</span>
                    <textarea name="description" rows="5" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('description', $editingProgram?->description) }}</textarea>
                    <x-admin.form-error field="description" />
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg">
                    <x-icon name="save" class="w-5 h-5" />
                    Simpan Program Studi
                </button>
            </form>
        </section>
    </div>
</x-admin.layout>
