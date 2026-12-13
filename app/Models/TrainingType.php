<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingType extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'name', 'icon', 'page', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function trainings(): HasMany
    {
        return $this->hasMany(Training::class);
    }
}
