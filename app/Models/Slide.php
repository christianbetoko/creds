<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Slide extends Model
{
    use HasFactory, HasTranslations;
    protected $fillable = [
        'name',
        'image',
        'link',
        'description',
        'status',
    ];
     protected $casts = [
        'status' => 'boolean'
    ];
    
    
}
