<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title',
        'link',
        'icon',
        'number',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'number' => 'integer',
            'status' => 'boolean',
        ];
    }
}
