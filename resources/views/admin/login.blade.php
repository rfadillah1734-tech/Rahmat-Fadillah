<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Portal Universitas Pendidikan</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-light-surface-container-low text-light-on-background font-body antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-page-mobile lg:px-page-desktop py-section-sm">
        <div class="w-full max-w-md flex flex-col gap-gutter-lg">
            <div class="flex flex-col items-center text-center gap-gutter-sm">
                <div class="w-12 h-12 rounded-lg bg-light-primary text-light-on-primary flex items-center justify-center shadow-sm">
                    <x-icon name="school" class="w-7 h-7" />
                </div>
                <h1 class="font-headline text-headline-md text-light-on-surface">Portal Admin Universitas Pendidikan</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Masuk untuk mengelola repositori perangkat ajar dan berita kampus.
                </p>
            </div>

            <main class="p-gutter-lg lg:p-gutter-xl rounded-xl border border-light-outline-variant bg-light-surface shadow-sm flex flex-col gap-gutter-lg">
                @if ($errors->any())
                    <div role="alert" class="p-gutter-md rounded-lg border border-light-error/30 bg-light-error-container text-light-on-error-container flex items-start gap-gutter-sm">
                        <x-icon name="error" class="w-5 h-5 shrink-0 mt-0.5" />
                        <p class="font-body text-body-md">{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-md" x-data="{ showPassword: false }">
                    @csrf

                    <label for="email" class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Email Institusi</span>
                        <div class="relative flex items-center">
                            <x-icon name="mail" class="w-5 h-5 text-light-on-surface-variant absolute left-gutter-md pointer-events-none" />
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="admin@universitaspendidikan.ac.id"
                                autocomplete="username"
                                autofocus
                                required
                                @class([
                                    'w-full min-h-[44px] pl-11 pr-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:ring-2 focus:outline-none',
                                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('email'),
                                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('email'),
                                ])
                            >
                        </div>
                        <x-admin.form-error field="email" />
                    </label>

                    <label for="password" class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                        <div class="relative flex items-center">
                            <x-icon name="lock" class="w-5 h-5 text-light-on-surface-variant absolute left-gutter-md pointer-events-none" />
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                                @class([
                                    'w-full min-h-[44px] pl-11 pr-11 py-gutter-sm rounded border bg-light-surface text-light-on-surface font-body text-body-md placeholder:text-light-on-surface-variant focus:ring-2 focus:outline-none',
                                    'border-light-error focus:border-light-error focus:ring-light-error/20' => $errors->has('password'),
                                    'border-light-outline-variant focus:border-light-primary focus:ring-light-primary/20' => ! $errors->has('password'),
                                ])
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                class="absolute right-gutter-sm w-9 h-9 flex items-center justify-center rounded text-light-on-surface-variant hover:text-light-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary"
                            >
                                <x-icon x-show="!showPassword" name="visibility" class="w-5 h-5" />
                                <x-icon x-show="showPassword" x-cloak name="visibility_off" class="w-5 h-5" />
                            </button>
                        </div>
                        <x-admin.form-error field="password" />
                    </label>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-[48px] rounded bg-light-primary text-light-on-primary hover:bg-light-tertiary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 font-label text-label-lg transition-colors duration-state-change ease-state-change mt-gutter-xs"
                    >
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="pt-gutter-md border-t border-light-outline-variant text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs min-h-[44px] font-label text-label-lg text-light-primary hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded-sm">
                        <x-icon name="arrow_back" class="w-[18px] h-[18px]" />
                        Kembali ke Beranda Portal
                    </a>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
