<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(string $path): StreamedResponse
    {
        $path = trim(str_replace('\\', '/', $path));
        abort_if($path === '' || str_contains($path, '..') || Str::startsWith($path, '/'), 404);

        $allowedPrefixes = ['news/', 'facilities/'];
        abort_unless(Str::startsWith($path, $allowedPrefixes), 404);

        $diskName = (string) config('filesystems.images_disk', 'public');
        $disk = Storage::disk($diskName);
        abort_unless($disk->exists($path), 404);

        return $disk->response($path);
    }
}
