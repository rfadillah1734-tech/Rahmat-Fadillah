<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'study_program_id',
    'title',
    'slug',
    'type',
    'semester',
    'author',
    'description',
    'file_path',
    'file_size',
    'download_count',
    'is_published',
])]
class TeachingMaterial extends Model
{
    public static function fileDisk(): string
    {
        return (string) config('filesystems.materials_disk', 'local');
    }

    /** @var array<string, string> */
    public const TYPES = [
        'rpp' => 'RPP',
        'modul_ajar' => 'Modul Ajar',
        'media' => 'Media',
        'asesmen' => 'Asesmen',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'semester' => 'integer',
            'file_size' => 'integer',
            'download_count' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<StudyProgram, $this>
     */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst(str_replace('_', ' ', $this->type));
    }

    public function fileExtension(): string
    {
        $ext = pathinfo($this->file_path, PATHINFO_EXTENSION);

        return strtoupper($ext ?: 'FILE');
    }

    public function formattedFileSize(): string
    {
        if ($this->file_size >= 1048576) {
            return number_format($this->file_size / 1048576, 1, ',', '.').' MB';
        }

        return number_format(max(1, (int) round($this->file_size / 1024)), 0, ',', '.').' KB';
    }

    public function formattedDownloadCount(): string
    {
        return number_format($this->download_count, 0, ',', '.').' unduhan';
    }
}
