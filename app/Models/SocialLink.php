<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Comptes officiels du CREDS sur les réseaux sociaux (cahier des charges, PAGE 34).
 * Gérés dans Filament : Informations & Paramètres du Site > Réseaux sociaux.
 */
class SocialLink extends Model
{
    use HasTranslations;

    private const CACHE_KEY = 'social_links.site';

    /** clé => [nom affiché, icône remixicon] */
    public const PLATFORMS = [
        'facebook' => ['Facebook', 'ri-facebook-fill'],
        'linkedin' => ['LinkedIn', 'ri-linkedin-fill'],
        'x' => ['X (Twitter)', 'ri-twitter-x-line'],
        'instagram' => ['Instagram', 'ri-instagram-line'],
        'youtube' => ['YouTube', 'ri-youtube-fill'],
        'tiktok' => ['TikTok', 'ri-tiktok-fill'],
        'whatsapp' => ['WhatsApp', 'ri-whatsapp-line'],
        'telegram' => ['Telegram', 'ri-telegram-fill'],
        'researchgate' => ['ResearchGate', 'ri-flask-line'],
        'google-scholar' => ['Google Scholar', 'ri-graduation-cap-line'],
        'other' => ['Autre', 'ri-global-line'],
    ];

    protected $fillable = ['platform', 'label', 'url', 'icon', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    protected static function booted(): void
    {
        // Le site lit les réseaux depuis le cache : on le vide à chaque modification.
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Réseaux actifs, dans l'ordre choisi, pour l'affichage public. */
    public static function forSite(): Collection
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, fn () => static::active()
                ->orderBy('sort_order')->orderBy('id')->get());
        } catch (\Throwable) {
            // Table absente (migration pas encore lancée) : on n'affiche rien plutôt que de casser la page.
            return new Collection;
        }
    }

    public static function platformOptions(): array
    {
        return array_map(fn (array $p) => $p[0], self::PLATFORMS);
    }

    public function name(): string
    {
        return $this->label ?: (self::PLATFORMS[$this->platform][0] ?? __('Réseau social'));
    }

    public function iconClass(): string
    {
        return $this->icon ?: (self::PLATFORMS[$this->platform][1] ?? 'ri-global-line');
    }
}
