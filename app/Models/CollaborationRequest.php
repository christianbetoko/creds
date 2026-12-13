<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollaborationRequest extends Model
{
    public const KINDS = [
        'expertise' => 'Demande d’expertise',
        'initiative' => 'Proposition d’initiative',
        'project' => 'Proposition de projet',
    ];

    public const STATUSES = [
        'pending' => 'À traiter',
        'in_progress' => 'En cours',
        'done' => 'Traitée',
        'archived' => 'Archivée',
    ];

    protected $fillable = [
        'kind', 'name', 'email', 'phone', 'organisation', 'subject', 'message', 'page', 'status', 'admin_note',
    ];

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }
}
