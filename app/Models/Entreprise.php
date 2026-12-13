<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Entreprise extends Model
{
    use HasFactory, HasTranslations;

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
        'presentation_file',
        'is_maintenance',
        'show_developer_credit',
    ];

    protected function casts(): array
    {
        return [
            'is_maintenance' => 'boolean',
            'show_developer_credit' => 'boolean',
        ];
    }
}
