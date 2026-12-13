<?php

namespace App\Filament\Support;

use Filament\Navigation\NavigationGroup;

/**
 * Groupes du menu de l'administration, dans l'ordre d'affichage.
 * Chaque ressource indique son groupe via ces constantes ($navigationGroup).
 */
class Menu
{
    /** Boîte de réception : tout ce que les visiteurs envoient (avec compteur de nouveautés). */
    public const DEMANDES = 'Demandes reçues';

    public const ACCUEIL = 'Page d’accueil';

    public const CREDS = 'Le CREDS';

    public const RECHERCHE = 'Recherche & expertise';

    public const ACTUALITES = 'Actualités & agenda';

    public const FORMATIONS = 'Formations & opportunités';

    public const MEDIAS = 'Médias & ressources';

    public const NEWSLETTER = 'Newsletter';

    /** Catégories et types utilisés par les autres rubriques : rarement modifiés, donc repliés. */
    public const REFERENCES = 'Listes de référence';

    public const PARAMETRES = 'Paramètres du site';

    /** @return array<NavigationGroup> */
    public static function groups(): array
    {
        return [
            NavigationGroup::make(self::DEMANDES),
            NavigationGroup::make(self::ACCUEIL),
            NavigationGroup::make(self::CREDS),
            NavigationGroup::make(self::RECHERCHE),
            NavigationGroup::make(self::ACTUALITES),
            NavigationGroup::make(self::FORMATIONS),
            NavigationGroup::make(self::MEDIAS),
            NavigationGroup::make(self::NEWSLETTER),
            NavigationGroup::make(self::REFERENCES)->collapsed(),
            NavigationGroup::make(self::PARAMETRES)->collapsed(),
        ];
    }
}
