<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const UPDATED_AT = null;

    public const ACTIONS = [
        'created' => 'Création',
        'updated' => 'Modification',
        'deleted' => 'Suppression',
    ];

    /** Libellés lisibles des types de contenus suivis. */
    public const SUBJECTS = [
        'StaticPage' => 'Page statique', 'TeamMember' => 'Membre / chercheur', 'TeamGroup' => 'Groupe d’équipe',
        'Program' => 'Programme', 'Project' => 'Projet', 'Publication' => 'Publication', 'Partner' => 'Partenaire',
        'Stat' => 'Chiffre clé', 'Event' => 'Événement', 'Training' => 'Formation', 'Opportunity' => 'Opportunité',
        'Article' => 'Actualité', 'Entry' => 'Expertise / impact', 'ResourceDocument' => 'Document',
        'Slide' => 'Slide', 'SocialLink' => 'Réseau social', 'Entreprise' => 'Informations du CREDS', 'User' => 'Utilisateur',
    ];

    protected $fillable = ['user_id', 'user_name', 'action', 'subject_type', 'subject_id', 'subject_label', 'changes'];

    protected $casts = ['changes' => 'array', 'created_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subjectLabel(): string
    {
        return self::SUBJECTS[class_basename($this->subject_type)] ?? class_basename($this->subject_type);
    }
}
