<x-admin.layout title="Kelola Perangkat Ajar" heading="Perangkat Ajar" subheading="Kelola berkas repositori yang tampil ke publik.">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
        <div class="lg:col-span-7">
            <x-admin.material-list :materials="$materials" />
        </div>
        <div class="lg:col-span-5">
            <x-admin.material-form :material="$editingMaterial" :study-programs="$studyPrograms" :types="$types" />
        </div>
    </div>
</x-admin.layout>
