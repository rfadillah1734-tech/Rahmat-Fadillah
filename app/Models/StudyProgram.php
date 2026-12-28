<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'level', 'description'])]
class StudyProgram extends Model
{
    /**
     * @return HasMany<TeachingMaterial, $this>
     */
    public function teachingMaterials(): HasMany
    {
        return $this->hasMany(TeachingMaterial::class);
    }
}
