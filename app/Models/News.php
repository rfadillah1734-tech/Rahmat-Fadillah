<?php

namespace App\Models;

use App\Support\IndonesianDate;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'body', 'image_path', 'published_at'])]
class News extends Model
{
    public static function imageDisk(): string
    {
        return (string) config('filesystems.images_disk', 'public');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function formattedDate(): string
    {
        return IndonesianDate::full($this->published_at);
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
