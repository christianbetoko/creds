<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Entreprise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sigle',
        'address',
        'phone',
        'email',
        'longitude',
        'latitude',
        'logo',
        'logo_white',
        'logo2',
        'logo2_white',
        'is_maintenance',
    ];

    protected function casts(): array
    {
        return [
            'is_maintenance' => 'boolean',
        ];
    }
}
