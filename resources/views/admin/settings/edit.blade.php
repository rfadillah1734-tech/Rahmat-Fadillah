<x-admin.layout title="Sambutan & Visi-Misi" heading="Sambutan Rektor dan Visi-Misi" subheading="Ubah konten yang tampil di beranda.">
    <section class="max-w-4xl p-gutter-lg rounded-xl border border-light-outline-variant bg-light-surface shadow-sm">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Sambutan Rektor</span>
                <textarea name="sambutan" rows="6" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('sambutan', $sambutan) }}</textarea>
                <x-admin.form-error field="sambutan" />
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Visi</span>
                <textarea name="visi" rows="4" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('visi', $visi) }}</textarea>
                <x-admin.form-error field="visi" />
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Misi</span>
                <textarea name="misi" rows="8" required class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface font-body text-body-md focus:ring-2 focus:ring-light-primary/20 focus:border-light-primary focus:outline-none">{{ old('misi', $misi) }}</textarea>
                <p class="font-body text-body-md text-light-on-surface-variant">Tulis satu misi per baris. Format opsional: <span class="font-mono">Judul: Deskripsi</span>.</p>
                <x-admin.form-error field="misi" />
            </label>

            <button type="submit" class="self-start inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary font-label text-label-lg">
                <x-icon name="save" class="w-5 h-5" />
                Simpan Pengaturan
            </button>
        </form>
    </section>
</x-admin.layout>
