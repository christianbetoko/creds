<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpportunityApplication extends Model
{
    public const STATUSES = [
        'pending' => 'Reçue',
        'reviewed' => 'Examinée',
        'shortlisted' => 'Présélectionnée',
        'accepted' => 'Acceptée',
        'rejected' => 'Refusée',
    ];

    protected $fillable = [
        'opportunity_id', 'name', 'email', 'phone', 'organisation', 'message',
        'cv_path', 'cv_name', 'document_path', 'document_name', 'status', 'admin_note',
    ];

    public function opportunity(): BelongsTo
    {
        return $this->belongsTo(Opportunity::class);
    }
}
