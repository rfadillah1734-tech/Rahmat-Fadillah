<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Portal Universitas Pendidikan</title>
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

        @if ($heading)
            <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface">{{ $heading }}</h1>
                @if ($subheading)
                    <p class="font-body text-body-md text-light-on-surface-variant">{{ $subheading }}</p>
                @endif
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
