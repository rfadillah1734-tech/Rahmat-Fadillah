<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public static function getValue(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * @return array<int, array{title: string, description: string}>
     */
    public static function parseMissions(?string $raw): array
    {
        if (! $raw) {
            return [];
        }

        $items = [];
        foreach (preg_split('/\r\n|\r|\n/', trim($raw)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (str_contains($line, ':')) {
                [$title, $description] = array_map('trim', explode(':', $line, 2));
                $items[] = ['title' => $title, 'description' => $description];
            } else {
                $items[] = ['title' => $line, 'description' => ''];
            }
        }

        return $items;
    }
}
