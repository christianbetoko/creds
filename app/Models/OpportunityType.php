<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpportunityType extends Model
{
    protected $fillable = ['slug', 'name', 'icon', 'page', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class);
    }
}
