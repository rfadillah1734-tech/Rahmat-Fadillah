<footer class="bg-light-primary text-light-on-primary border-t border-light-tertiary">
    <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-lg md:gap-gutter-xl">
        <div class="md:col-span-5 flex flex-col gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <x-icon name="school" class="w-6 h-6 text-light-secondary-container shrink-0" />
                <span class="font-headline text-headline-sm text-light-on-primary">Universitas Pendidikan</span>
            </div>
            <p class="font-body text-body-md text-light-on-primary max-w-prose">
                Jl. Pendidikan Raya No. 142, Kota Bandung 40154, Jawa Barat.
                Email: humas@universitaspendidikan.ac.id • Telp: (022) 2013-163
            </p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-label text-label-lg text-light-secondary-container">Tautan Cepat</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a href="{{ route('home') }}" class="font-body text-body-md text-light-on-primary hover:underline">Beranda</a></li>
                <li><a href="{{ route('home') }}#program-studi" class="font-body text-body-md text-light-on-primary hover:underline">Program Studi</a></li>
                <li><a href="{{ route('home') }}#fasilitas" class="font-body text-body-md text-light-on-primary hover:underline">Fasilitas Kampus</a></li>
                <li><a href="{{ route('home') }}#berita-pengumuman" class="font-body text-body-md text-light-on-primary hover:underline">Berita &amp; Pengumuman</a></li>
            </ul>
        </div>

        <div class="md:col-span-4 flex flex-col gap-gutter-sm">
            <h3 class="font-label text-label-lg text-light-secondary-container">Layanan Akademik</h3>
            <ul class="flex flex-col gap-gutter-xs">
                <li><a href="{{ route('home') }}#repositori" class="font-body text-body-md text-light-on-primary hover:underline">Repositori Perangkat Ajar</a></li>
                <li><a href="{{ route('home') }}#login-admin" class="font-body text-body-md text-light-on-primary hover:underline">Login Admin</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-light-tertiary">
        <div class="max-w-7xl mx-auto px-page-mobile lg:px-page-desktop py-gutter-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-xs">
            <p class="font-body text-body-md text-light-on-primary">&copy; {{ date('Y') }} Universitas Pendidikan. Hak cipta dilindungi.</p>
            <p class="font-label text-label-sm text-light-secondary-container">Portal Akademik Terintegrasi</p>
        </div>
    </div>
</footer>
