<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingRegistration extends Model
{
    public const STATUSES = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'waitlist' => 'Liste d’attente',
        'declined' => 'Refusée',
    ];

    protected $fillable = [
        'training_id', 'name', 'email', 'phone', 'organisation', 'profession', 'message', 'status', 'admin_note',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
}
