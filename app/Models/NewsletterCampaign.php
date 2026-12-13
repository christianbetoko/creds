<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsletterCampaign extends Model
{
    protected $fillable = ['subject', 'body', 'status', 'recipients_count', 'failed_count', 'sent_at'];

    protected $casts = ['sent_at' => 'datetime'];

    public function isSent(): bool
    {
        return $this->status === 'sent';
    }
}
