<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollaborationRequest extends Model
{
    public const KINDS = [
        'expertise' => 'Demande d’expertise',
        'initiative' => 'Proposition d’initiative',
        'project' => 'Proposition de projet',
        'partnership' => 'Proposition de partenariat',
        'article' => 'Soumission d’article (revue)',
        'funding' => 'Proposition de financement',
    ];

    /** Types pour lesquels le formulaire propose une pièce jointe. */
    public const WITH_ATTACHMENT = ['article', 'project', 'partnership', 'funding'];

    /** Libellés propres à chaque type de formulaire. */
    public const FORM_LABELS = [
        'article' => ['subject' => 'Titre de l’article *', 'message' => 'Résumé de l’article et informations sur les auteurs *', 'attachment' => 'Manuscrit (PDF, Word — 10 Mo max.)', 'button' => 'Soumettre l’article'],
        'partnership' => ['subject' => 'Objet du partenariat envisagé', 'message' => 'Présentez votre institution et le partenariat envisagé (recherche, formation, expertise, financement…) *', 'attachment' => 'Document de présentation (facultatif)', 'button' => 'Proposer le partenariat'],
        'funding' => ['subject' => 'Programme ou projet concerné', 'message' => 'Décrivez la proposition de financement (bailleur, montant indicatif, calendrier, thématique) *', 'attachment' => 'Document (facultatif)', 'button' => 'Envoyer la proposition'],
        'project' => ['attachment' => 'Note de projet (facultatif)'],
    ];

    public const STATUSES = [
        'pending' => 'À traiter',
        'in_progress' => 'En cours',
        'done' => 'Traitée',
        'archived' => 'Archivée',
    ];

    protected $fillable = [
        'kind', 'name', 'email', 'phone', 'organisation', 'subject', 'message', 'attachment_path', 'attachment_name', 'page', 'status', 'admin_note',
    ];

    public static function label(string $kind, string $field, string $default): string
    {
        return __(self::FORM_LABELS[$kind][$field] ?? $default);
    }

    public function kindLabel(): string
    {
        return __(self::KINDS[$this->kind] ?? $this->kind);
    }
}
