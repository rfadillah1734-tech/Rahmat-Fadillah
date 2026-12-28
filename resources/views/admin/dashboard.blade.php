<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — Portal Universitas Pendidikan</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-light-surface-container-low text-light-on-background font-body antialiased">
    <x-admin.header :user="auth()->user()" />

    <main class="flex-1 max-w-7xl w-full mx-auto px-page-mobile lg:px-page-desktop py-gutter-lg lg:py-section-sm flex flex-col gap-gutter-xl">
        @if (session('status'))
            <div role="status" class="p-gutter-md rounded-lg border border-success/30 bg-success-container text-on-success-container flex items-center gap-gutter-sm">
                <x-icon name="verified" class="w-5 h-5 shrink-0" />
                <p class="font-body text-body-md">{{ session('status') }}</p>
            </div>
        @endif

        <section id="ringkasan" aria-label="Ringkasan Statistik" class="flex flex-col gap-gutter-md">
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface">Ringkasan Repositori</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-sm lg:gap-gutter-md">
                <x-admin.stat-card
                    label="Total Perangkat Ajar"
                    :value="number_format($stats['totalMaterials'], 0, ',', '.')"
                    note="Termasuk berkas terbit dan draf"
                />
                <x-admin.stat-card
                    label="Total Unduhan"
                    :value="number_format($stats['totalDownloads'], 0, ',', '.')"
                    note="Akumulasi seluruh perangkat ajar"
                />
                <x-admin.stat-card
                    label="Program Studi Aktif"
                    :value="number_format($stats['studyPrograms'], 0, ',', '.')"
                    note="Sumber data perangkat ajar"
                />
                <x-admin.stat-card
                    label="Draf"
                    :value="number_format($stats['drafts'], 0, ',', '.')"
                    note="Belum dipublikasikan"
                    tone="secondary"
                />
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-start">
            <div class="lg:col-span-7">
                <x-admin.material-list :materials="$materials" />
            </div>
            <div class="lg:col-span-5">
                <x-admin.material-form
                    :material="$editingMaterial"
                    :study-programs="$studyPrograms"
                    :types="$types"
                />
            </div>
        </div>
    </main>
</body>
</html>
