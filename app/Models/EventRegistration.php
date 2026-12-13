<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventRegistration extends Model
{
    public const STATUSES = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'cancelled' => 'Annulée',
    ];

    protected $fillable = ['event_id', 'name', 'email', 'phone', 'organisation', 'message', 'status'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
