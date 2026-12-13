<?php

namespace App\Support;

use App\Models\Entry;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\Training;

/**
 * Chiffres clés de l'accueil (cahier des charges : « uniquement données vérifiées »).
 * Chaque source est calculée à partir des contenus publiés dans l'administration.
 */
class KeyFigures
{
    public const MANUAL = 'manual';

    /** Source => [titre FR, titre EN, icône, lien, explication pour l'admin]. */
    public const SOURCES = [
        'projects' => ['Projets de recherche', 'Research projects', 'bi bi-briefcase', '/projets', 'Nombre de projets publiés (rubrique Projets de recherche).'],
        'publications' => ['Publications', 'Publications', 'bi bi-journal-text', '/articles', 'Nombre de publications publiées (rubrique Publications scientifiques).'],
        'researchers' => ['Chercheurs', 'Researchers', 'bi bi-people', '/chercheurs', 'Nombre de membres actifs du groupe « Chercheurs » (rubrique Membres de l’équipe).'],
        'trained' => ['Personnes formées', 'People trained', 'bi bi-mortarboard', '/formations', 'Somme des « personnes effectivement formées » saisies sur les formations publiées.'],
        'partners' => ['Partenaires', 'Partners', 'bi bi-diagram-3', '/universites', 'Nombre de partenaires actifs (rubrique Partenaires).'],
        'communities' => ['Communautés accompagnées', 'Communities supported', 'bi bi-house-heart', '/histoires-impact', 'Somme des « communautés accompagnées » saisies sur les réalisations publiées.'],
    ];

    /** @return array<string, string> Options du sélecteur de l'admin. */
    public static function options(): array
    {
        return collect(self::SOURCES)->map(fn (array $source) => $source[0].' (calcul automatique)')->all()
            + [self::MANUAL => 'Valeur saisie manuellement (à vérifier)'];
    }

    public static function compute(string $source): ?int
    {
        return match ($source) {
            'projects' => Project::where('is_published', true)->count(),
            'publications' => Publication::where('is_published', true)->count(),
            'researchers' => TeamMember::where('is_active', true)->where('group', 'chercheur')->count(),
            'trained' => (int) Training::where('is_published', true)->sum('trained_count'),
            'partners' => Partner::where('is_active', true)->count(),
            'communities' => (int) Entry::where('is_published', true)->sum('communities_count'),
            default => null,
        };
    }
}
