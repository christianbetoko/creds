<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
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
