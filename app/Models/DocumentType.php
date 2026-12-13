<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    public const SECTIONS = [
        'rapports-annuels' => 'Page Rapports annuels',
        'documents' => 'Page Documents',
        'donnees' => 'Page Données',
    ];

    protected $fillable = ['slug', 'name', 'icon', 'section', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function documents()
    {
        return $this->hasMany(ResourceDocument::class, 'type', 'slug');
    }
}
