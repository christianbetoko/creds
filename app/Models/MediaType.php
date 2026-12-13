<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class MediaType extends Model
{
    use HasTranslations;

    protected $fillable = ['slug', 'name', 'icon', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function items()
    {
        return $this->hasMany(MediaItem::class, 'type', 'slug');
    }

    /** @return array<string, array{0: string, 1: string}> slug => [nom, icône] */
    public static function map(bool $onlyActive = false): array
    {
        return static::query()
            ->when($onlyActive, fn ($q) => $q->where('is_active', true))
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->mapWithKeys(fn (self $t) => [$t->slug => [$t->name, $t->icon]])
            ->all();
    }
}
