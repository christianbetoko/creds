<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$head = fn (string $title, string $subtitle) => [
    $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Recherche'),
    $f('title', 'Titre de la page', 'text', 'En-tête', $title),
    $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $subtitle),
];

$block = fn (string $icon, string $name, string $text) => ['icon' => $icon, 'name' => $name, 'text' => $text];

$blockItems = ['items' => [
    ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
    ['key' => 'name', 'label' => 'Titre', 'type' => 'text'],
    ['key' => 'text', 'label' => 'Description', 'type' => 'text'],
]];

$buttons = fn (array $defs) => collect($defs)->flatMap(fn ($d, $i) => [
    $f('btn'.($i + 1).'_label', 'Bouton '.($i + 1).' — texte', 'text', 'Boutons', $d[0]),
    $f('btn'.($i + 1).'_url', 'Bouton '.($i + 1).' — lien', 'text', 'Boutons', $d[1]),
])->values()->all();

$f = $f;

return [
    'axes-recherche' => [
        'title' => 'Axes de recherche',
        'fields' => [
            ...$head('Axes de recherche', 'Le cœur scientifique du site : une recherche interdisciplinaire sur l’environnement et le développement social.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Cœur scientifique'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Une recherche interdisciplinaire'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Le CREDS associe environnement, société, économie et culture pour répondre aux défis de la République démocratique du Congo. Ses axes de recherche sont déclinés en 8 programmes scientifiques.'),
            $f('blocks_title', 'Titre de la liste', 'text', 'Axes et démarches', 'Ce que couvre la recherche au CREDS'),
            $f('blocks', 'Axes et démarches', 'repeater', 'Axes et démarches', [
                $block('ri-team-line', 'Équipes interdisciplinaires', 'Des équipes qui croisent les disciplines pour traiter des problèmes complexes.'),
                $block('ri-flask-line', 'Protocoles et méthodes', 'Des protocoles et méthodes documentés pour des résultats vérifiables.'),
                $block('ri-map-pin-user-line', 'Écoles de terrain', 'Un apprentissage de la recherche directement sur le terrain.'),
                $block('ri-questionnaire-line', 'Enquêtes qualitatives et quantitatives', 'Des enquêtes pour comprendre les réalités sociales et environnementales.'),
                $block('ri-database-2-line', 'Bases de données', 'Des données environnementales à publier progressivement selon validation.'),
                $block('ri-map-2-line', 'Cartographies environnementales', 'Des cartes pour visualiser les enjeux et les risques.'),
                $block('ri-book-open-line', 'Articles et ouvrages issus des projets', 'Les productions scientifiques tirées des projets de recherche.'),
            ], $blockItems),
            ...$buttons([['Voir les 8 programmes', '/programmes'], ['Voir les projets', '/projets'], ['Voir les données', '/donnees']]),
        ],
    ],

    'equipes-recherche' => [
        'title' => 'Équipes de recherche',
        'fields' => [
            ...$head('Équipes de recherche', 'Des équipes interdisciplinaires rattachées aux programmes scientifiques du CREDS.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Acteurs de la recherche'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Des équipes interdisciplinaires'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Les huit programmes scientifiques sont mis en œuvre par des équipes interdisciplinaires, coordonnées par le Comité scientifique.'),
            $f('blocks_title', 'Titre de la liste', 'text', 'Disciplines', 'Un croisement de regards'),
            $f('blocks', 'Disciplines', 'repeater', 'Disciplines', [
                $block('ri-leaf-line', 'Environnement', 'Écosystèmes, pollution, climat et gestion des ressources.'),
                $block('ri-group-line', 'Société', 'Participation citoyenne, cohésion sociale et comportements.'),
                $block('ri-line-chart-line', 'Économie', 'Développement territorial, entrepreneuriat vert et durabilité.'),
                $block('ri-palette-line', 'Culture', 'Savoirs endogènes et connaissances locales.'),
            ], $blockItems),
            $f('programs_title', 'Titre de la liste des programmes', 'text', 'Programmes', 'Équipes par programme'),
            $f('empty_team', 'Texte si l’équipe n’est pas renseignée', 'text', 'Programmes', 'Équipe à renseigner'),
            ...$buttons([['Découvrir les chercheurs', '/chercheurs'], ['Voir les programmes', '/programmes']]),
        ],
    ],

    'observatoires' => [
        'title' => 'Observatoires',
        'fields' => [
            ...$head('Observatoires', 'La dimension data du CREDS : données, cartographies et indicateurs environnementaux.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Données, cartographie & observatoires'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Transformer les données en actif scientifique'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'La base de données environnementales envisagée pour Kinshasa sera publiée progressivement, selon validation, avec ses métadonnées, ses méthodes et ses sources.'),
            $f('blocks_title', 'Titre de la liste', 'text', 'Contenus', 'Ce que proposera l’observatoire'),
            $f('blocks', 'Contenus', 'repeater', 'Contenus', [
                $block('ri-database-2-line', 'Base de données environnementales pour Kinshasa', 'À publier progressivement selon validation.'),
                $block('ri-heart-pulse-line', 'Indicateurs de santé environnementale', 'Des indicateurs pour suivre la qualité de vie.'),
                $block('ri-map-2-line', 'Cartographies environnementales et de risques', 'Des cartes pour localiser les enjeux et les risques.'),
                $block('ri-file-list-3-line', 'Métadonnées, méthodes et sources', 'La traçabilité de chaque jeu de données.'),
                $block('ri-download-cloud-line', 'Téléchargements et visualisations', 'Interactives ou téléchargeables, selon les droits.'),
                $block('ri-lock-line', 'Accès, anonymisation et protection', 'Une politique d’accès et de protection des données.'),
            ], $blockItems),
            ...$buttons([['Explorer les données', '/donnees'], ['Voir les cartes', '/galerie']]),
        ],
    ],

    'programmes' => [
        'title' => '8 programmes',
        'fields' => [
            ...$head('Les 8 programmes scientifiques', 'Le portefeuille scientifique du CREDS : chaque programme est une mini-page scientifique.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Portefeuille scientifique'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Huit programmes, une même ambition'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Pour chaque programme : responsable, équipe, problématique, projets, publications, événements et résultats.'),
            $f('explore_label', 'Bouton d’un programme', 'text', 'Liste', 'Explorer un programme'),
            $f('empty_text', 'Texte si aucun programme', 'textarea', 'Liste', 'Les programmes seront présentés prochainement.'),
            $f('cta_title', 'Appel à l’action — titre', 'text', 'Appel à l’action', 'Des projets pour chaque programme'),
            $f('cta_text', 'Appel à l’action — texte', 'textarea', 'Appel à l’action', 'Découvrez comment les programmes se traduisent en projets de recherche documentés.'),
            $f('cta_button', 'Appel à l’action — bouton', 'text', 'Appel à l’action', 'Voir les projets'),
        ],
    ],

    'projets' => [
        'title' => 'Projets',
        'fields' => [
            ...$head('Projets de recherche', 'Du problème à l’impact : des projets présentés comme des objets scientifiques documentés.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Du problème à l’impact'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Nos projets'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Chaque fiche présente le contexte, les objectifs, la méthodologie, la localisation, la période, l’équipe, les partenaires, le financement, les résultats et l’impact.'),
            $f('search_placeholder', 'Texte de la recherche', 'text', 'Liste', 'Rechercher un projet…'),
            $f('filter_all', 'Libellé « tous »', 'text', 'Liste', 'Tous'),
            $f('empty_text', 'Texte si aucun projet', 'textarea', 'Liste', 'Aucun projet n’est publié pour le moment.'),
            $f('form_title', 'Formulaire — titre', 'text', 'Proposer un projet', 'Proposer un projet'),
            $f('form_text', 'Formulaire — texte', 'textarea', 'Proposer un projet', 'Vous souhaitez collaborer avec le CREDS sur un projet de recherche ? Décrivez votre idée, l’équipe du centre vous répondra.'),
        ],
    ],

    'chercheurs' => [
        'title' => 'Chercheurs',
        'fields' => [
            ...$head('Nos chercheurs', 'Annuaire scientifique : chaque chercheur est présenté comme un profil scientifique.'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Annuaire scientifique'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Les femmes et les hommes de la recherche'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Grade, expertise, institution et liens scientifiques (ORCID, Google Scholar, ResearchGate) lorsqu’ils sont disponibles.'),
            $f('search_placeholder', 'Texte de la recherche', 'text', 'Liste', 'Rechercher un chercheur…'),
            $f('empty_text', 'Texte si aucun résultat', 'textarea', 'Liste', 'Aucun chercheur ne correspond à votre recherche.'),
            $f('cta_title', 'Appel à l’action — titre', 'text', 'Appel à l’action', 'Découvrir leurs travaux'),
            $f('cta_text', 'Appel à l’action — texte', 'textarea', 'Appel à l’action', 'Parcourez les publications scientifiques issues des recherches du CREDS.'),
            $f('cta_button', 'Appel à l’action — bouton', 'text', 'Appel à l’action', 'Voir toutes les publications'),
        ],
    ],
];
