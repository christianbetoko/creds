<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasTranslations;

    protected $fillable = [
        'title', 'slug', 'event_type', 'summary', 'description', 'image', 'starts_at', 'ends_at',
        'location', 'is_online', 'online_url', 'speakers', 'program', 'registration_enabled',
        'registration_deadline', 'capacity', 'registration_url', 'is_featured', 'is_published',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'registration_deadline' => 'datetime',
        'speakers' => 'array',
        'program' => 'array',
        'is_online' => 'boolean',
        'registration_enabled' => 'boolean',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'capacity' => 'integer',
    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(EventType::class, 'event_type', 'slug');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->where('ends_at', '>=', now())
            ->orWhere(fn (Builder $q) => $q->whereNull('ends_at')->where('starts_at', '>=', now()->startOfDay())));
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q
            ->where('ends_at', '<', now())
            ->orWhere(fn (Builder $q) => $q->whereNull('ends_at')->where('starts_at', '<', now()->startOfDay())));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }

    public function isPast(): bool
    {
        return ($this->ends_at ?? $this->starts_at->copy()->endOfDay())->isPast();
    }

    public function isOngoing(): bool
    {
        return $this->starts_at->isPast() && ! $this->isPast();
    }

    public function activeRegistrationsCount(): int
    {
        return $this->registrations()->where('status', '!=', 'cancelled')->count();
    }

    public function isFull(): bool
    {
        return $this->capacity !== null && $this->activeRegistrationsCount() >= $this->capacity;
    }

    public function registrationOpen(): bool
    {
        return $this->registration_enabled
            && ! $this->isPast()
            && ($this->registration_deadline === null || $this->registration_deadline->isFuture());
    }

    public function seatsLeft(): ?int
    {
        return $this->capacity === null ? null : max(0, $this->capacity - $this->activeRegistrationsCount());
    }

    public function summaryText(int $limit = 180): string
    {
        return $this->summary ?: str(strip_tags((string) $this->description))->squish()->limit($limit)->toString();
    }

    public function dateRangeLabel(): string
    {
        $start = $this->starts_at;
        $end = $this->ends_at;

        if (! $end || $end->isSameDay($start)) {
            return $start->translatedFormat('l j F Y');
        }

        return $start->translatedFormat('j F').' – '.$end->translatedFormat('j F Y');
    }

    public function timeLabel(): ?string
    {
        $start = $this->starts_at;

        if ($start->format('H:i') === '00:00') {
            return null;
        }

        $label = $start->format('H\hi');

        if ($this->ends_at && $this->ends_at->isSameDay($start)) {
            $label .= ' – '.$this->ends_at->format('H\hi');
        }

        return $label;
    }

    public function googleCalendarUrl(): string
    {
        $end = $this->ends_at ?? $this->starts_at->copy()->addHours(2);

        return 'https://calendar.google.com/calendar/render?'.http_build_query([
            'action' => 'TEMPLATE',
            'text' => $this->title,
            'dates' => $this->starts_at->utc()->format('Ymd\THis\Z').'/'.$end->copy()->utc()->format('Ymd\THis\Z'),
            'details' => $this->summaryText(300),
            'location' => $this->is_online ? ($this->online_url ?: __('En ligne')) : (string) $this->location,
        ]);
    }

    public function toIcs(): string
    {
        $end = $this->ends_at ?? $this->starts_at->copy()->addHours(2);
        $escape = fn (string $v) => addcslashes(str_replace(["\r\n", "\n"], '\n', $v), ',;');

        return implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//CREDS//Agenda//FR',
            'BEGIN:VEVENT',
            'UID:event-'.$this->id.'@creds.cd',
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$this->starts_at->copy()->utc()->format('Ymd\THis\Z'),
            'DTEND:'.$end->copy()->utc()->format('Ymd\THis\Z'),
            'SUMMARY:'.$escape($this->title),
            'DESCRIPTION:'.$escape($this->summaryText(300)),
            'LOCATION:'.$escape($this->is_online ? __('En ligne') : (string) $this->location),
            'URL:'.route('events.show', $this->slug),
            'END:VEVENT',
            'END:VCALENDAR',
        ])."\r\n";
    }
}
