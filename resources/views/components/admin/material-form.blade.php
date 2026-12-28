@props([
    'material' => null,
    'studyPrograms',
    'types',
])

@php
    $isEditing = $material !== null;
    $formAction = $isEditing ? route('admin.materials.update', $material) : route('admin.materials.store');
    $publishedValue = (string) old('is_published', $isEditing ? ($material->is_published ? '1' : '0') : '1');
@endphp

<section id="form-perangkat" class="p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
        <h2 class="font-headline text-headline-sm text-light-on-surface">
            {{ $isEditing ? 'Ubah Perangkat Ajar' : 'Tambah Perangkat Ajar' }}
        </h2>
        @if ($isEditing)
            <a
                href="{{ route('admin.materials.create') }}"
                class="font-label text-label-sm text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm"
            >
                Buat Baru
            </a>
        @endif
    </div>

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="flex flex-col gap-gutter-md" x-data="{ fileName: '' }">
        @csrf
        @if ($isEditing)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Judul Perangkat Ajar</span>
            <input
                name="title"
                type="text"
                value="{{ old('title', $material?->title) }}"
                placeholder="Contoh: Modul Ajar Statistika Pendidikan"
                required
                @class([
                    'w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:ring-2 focus:outline-none',
                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('title'),
                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('title'),
                ])
            >
            <x-admin.form-error field="title" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Nama Penulis / Dosen</span>
            <input
                name="author"
                type="text"
                value="{{ old('author', $material?->author) }}"
                placeholder="Contoh: Dr. Ratna Sari, M.Pd."
                required
                @class([
                    'w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:ring-2 focus:outline-none',
                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('author'),
                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('author'),
                ])
            >
            <x-admin.form-error field="author" />
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Program Studi</span>
                <select
                    name="study_program_id"
                    required
                    @class([
                        'w-full min-h-[44px] px-gutter-sm py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md focus:ring-2 focus:outline-none',
                        'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('study_program_id'),
                        'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('study_program_id'),
                    ])
                >
                    <option value="">Pilih Program Studi</option>
                    @foreach ($studyPrograms as $program)
                        <option value="{{ $program->id }}" @selected((string) old('study_program_id', $material?->study_program_id) === (string) $program->id)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
                <x-admin.form-error field="study_program_id" />
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Jenis</span>
                <select
                    name="type"
                    required
                    @class([
                        'w-full min-h-[44px] px-gutter-sm py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md focus:ring-2 focus:outline-none',
                        'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('type'),
                        'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('type'),
                    ])
                >
                    @foreach ($types as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $material?->type) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <x-admin.form-error field="type" />
            </label>
        </div>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Semester</span>
            <select
                name="semester"
                required
                @class([
                    'w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md focus:ring-2 focus:outline-none',
                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('semester'),
                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('semester'),
                ])
            >
                @for ($i = 1; $i <= 8; $i++)
                    <option value="{{ $i }}" @selected((string) old('semester', $material?->semester ?? 1) === (string) $i)>
                        Semester {{ $i }}
                    </option>
                @endfor
            </select>
            <x-admin.form-error field="semester" />
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Deskripsi</span>
            <textarea
                name="description"
                rows="3"
                placeholder="Ringkasan isi perangkat ajar..."
                @class([
                    'w-full px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:ring-2 focus:outline-none',
                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('description'),
                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('description'),
                ])
            >{{ old('description', $material?->description) }}</textarea>
            <x-admin.form-error field="description" />
        </label>

        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Status Penerbitan</span>
            <input type="hidden" name="is_published" value="0">
            <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
                <input
                    type="checkbox"
                    name="is_published"
                    value="1"
                    @checked($publishedValue === '1')
                    class="w-5 h-5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary"
                >
                <span class="font-body text-body-md text-light-on-surface">Terbitkan ke repositori publik</span>
            </label>
            <p class="font-body text-body-md text-light-on-surface-variant">Tidak dicentang akan disimpan sebagai Draf.</p>
            <x-admin.form-error field="is_published" />
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Unggah Berkas (PDF / DOCX / PPTX)</span>
            <label
                @class([
                    'flex flex-col items-center justify-center gap-gutter-xs p-gutter-lg rounded-lg border-2 border-dashed bg-light-surface-container-low hover:border-light-primary cursor-pointer transition-colors duration-state-change',
                    'border-light-error' => $errors->has('file'),
                    'border-light-outline-variant' => ! $errors->has('file'),
                ])
            >
                <x-icon name="upload_file" class="w-7 h-7 text-light-primary" />
                <span class="font-label text-label-lg text-light-on-surface text-center" x-text="fileName || 'Pilih berkas dari komputer'">
                    Pilih berkas dari komputer
                </span>
                <span class="font-body text-body-md text-light-on-surface-variant text-center">
                    PDF, DOCX, atau PPTX • Maksimal 4 MB
                </span>
                @if ($isEditing)
                    <span class="font-mono text-mono-sm text-light-primary text-center">
                        Berkas saat ini: {{ $material->fileExtension() }} ({{ $material->formattedFileSize() }})
                    </span>
                @endif
                <input
                    name="file"
                    type="file"
                    accept=".pdf,.docx,.pptx"
                    @change="fileName = $event.target.files[0]?.name || ''"
                    class="sr-only"
                    @required(! $isEditing)
                >
            </label>
            <x-admin.form-error field="file" />
        </div>

        <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 font-label text-label-lg transition-colors duration-state-change ease-state-change"
        >
            <x-icon name="save" class="w-5 h-5" />
            Simpan Perangkat Ajar
        </button>
    </form>
</section>
