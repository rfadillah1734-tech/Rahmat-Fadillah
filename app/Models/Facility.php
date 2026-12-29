<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'description', 'image_path'])]
class Facility extends Model
{
    public static function imageDisk(): string
    {
        return (string) config('filesystems.images_disk', 'public');
    }

    public function imageUrl(): ?string
    {
        $path = $this->image_path;
        if (! is_string($path) || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/') && is_file(public_path($path))) {
            return asset($path);
        }

        return route('media.show', ['path' => $path]);
    }
}
