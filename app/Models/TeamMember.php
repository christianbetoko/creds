<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    public const SOCIALS = [
        'linkedin' => ['LinkedIn', 'ri-linkedin-fill'],
        'facebook' => ['Facebook', 'ri-facebook-fill'],
        'twitter' => ['X (Twitter)', 'ri-twitter-x-fill'],
        'orcid' => ['ORCID', 'ri-profile-line'],
        'google_scholar' => ['Google Scholar', 'ri-graduation-cap-line'],
        'researchgate' => ['ResearchGate', 'ri-global-line'],
    ];

    protected $fillable = [
        'name', 'group', 'role', 'grade', 'institution', 'expertise', 'bio', 'photo',
        'email', 'phone', 'linkedin', 'facebook', 'twitter', 'orcid', 'google_scholar',
        'researchgate', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function photoUrl(): ?string
    {
        return filled($this->photo) ? asset('storage/'.$this->photo) : null;
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
    }

    /** @return array<int, array{label: string, icon: string, url: string}> */
    public function socialLinks(): array
    {
        $links = [];

        foreach (self::SOCIALS as $field => [$label, $icon]) {
            if (filled($this->{$field})) {
                $links[] = ['label' => $label, 'icon' => $icon, 'url' => $this->{$field}];
            }
        }

        if (filled($this->email)) {
            $links[] = ['label' => 'E-mail', 'icon' => 'ri-mail-line', 'url' => 'mailto:'.$this->email];
        }

        return $links;
    }
}
