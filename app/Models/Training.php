<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Training extends Model
{
    use HasUniqueSlug, HasTranslations;

    public const FORMATS = [
        'presentiel' => 'Présentiel',
        'en-ligne' => 'En ligne',
        'hybride' => 'Hybride',
    ];

    protected $fillable = [
        'training_type_id', 'title', 'slug', 'summary', 'description', 'objectives', 'audience', 'prerequisites',
        'format', 'duration', 'location', 'trainer', 'start_date', 'end_date', 'registration_deadline', 'fee',
        'seats', 'trained_count', 'registration_url', 'accepts_registrations', 'file', 'image', 'is_featured', 'is_published',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'registration_deadline' => 'date',
        'accepts_registrations' => 'boolean',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(TrainingType::class, 'training_type_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(TrainingRegistration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    // À venir ou en cours : pas de date de fin dépassée.
    public function scopeUpcoming(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where(fn ($q) => $q
            ->where(fn ($w) => $w->whereNotNull('end_date')->whereDate('end_date', '>=', $today))
            ->orWhere(fn ($w) => $w->whereNull('end_date')->where(fn ($x) => $x->whereNull('start_date')->orWhereDate('start_date', '>=', $today))));
    }

    public function scopePast(Builder $query): Builder
    {
        $today = now()->toDateString();

        return $query->where(fn ($q) => $q
            ->where(fn ($w) => $w->whereNotNull('end_date')->whereDate('end_date', '<', $today))
            ->orWhere(fn ($w) => $w->whereNull('end_date')->whereNotNull('start_date')->whereDate('start_date', '<', $today)));
    }

    public function isPast(): bool
    {
        $end = $this->end_date ?? $this->start_date;

        return $end !== null && $end->lt(now()->startOfDay());
    }

    public function registrationsClosed(): bool
    {
        if ($this->isPast()) {
            return true;
        }

        if ($this->registration_deadline && $this->registration_deadline->lt(now()->startOfDay())) {
            return true;
        }

        return $this->seats !== null && $this->registrations()->count() >= $this->seats;
    }

    public function canReceiveRegistrations(): bool
    {
        return $this->is_published && $this->accepts_registrations && ! $this->registrationsClosed();
    }

    public function formatLabel(): ?string
    {
        return $this->format ? __(self::FORMATS[$this->format] ?? $this->format) : null;
    }

    public function dates(): ?string
    {
        if (! $this->start_date) {
            return null;
        }

        if (! $this->end_date || $this->end_date->isSameDay($this->start_date)) {
            return $this->start_date->translatedFormat('j F Y');
        }

        return $this->start_date->translatedFormat('j F Y').' → '.$this->end_date->translatedFormat('j F Y');
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function fileUrl(): ?string
    {
        return $this->file ? asset('storage/'.$this->file) : null;
    }

    public function summaryText(int $limit = 160): string
    {
        return Str::limit(trim(strip_tags((string) ($this->summary ?: $this->description))), $limit);
    }
}
