<?php

// Pages de la rubrique « Actualités & Événements » pilotées par le module Événements.
$pages = [
    'agenda' => [
        'Agenda',
        'Le calendrier annuel du CREDS',
        'Congrès, journées scientifiques, séminaires, panels, tables rondes, webinaires et conférences : retrouvez le calendrier annuel avec programme et inscription.',
        'Faire vivre la communauté scientifique',
    ],
    'conferences' => [
        'Conférences',
        'Conférences, panels et tables rondes',
        'Les rendez-vous publics du CREDS : conférences publiques, panels d’experts et tables rondes ouverts à la communauté.',
        'Conférences publiques',
    ],
    'congres' => [
        'Congrès',
        'Le congrès scientifique annuel',
        'Le programme du CREDS prévoit un congrès scientifique annuel. Retrouvez ici ses éditions, son programme et les modalités d’inscription.',
        'Congrès scientifique annuel',
    ],
];

$result = [];

foreach ($pages as $slug => [$title, $introTitle, $subtitle, $eyebrow]) {
    $result[$slug] = [
        'title' => $title,
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Actualités & Événements'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => $title],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => $subtitle],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => $eyebrow],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => $introTitle],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'Une présence scientifique vivante : suivez les rendez-vous du CREDS, consultez les programmes et inscrivez-vous en ligne.'],

            ['key' => 'next_label', 'label' => 'Libellé « prochain rendez-vous »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Prochain rendez-vous'],
            ['key' => 'upcoming_title', 'label' => 'Titre « à venir »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Rendez-vous à venir'],
            ['key' => 'past_title', 'label' => 'Titre « archives »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Événements passés'],
            ['key' => 'empty_upcoming', 'label' => 'Texte si aucun événement à venir', 'type' => 'textarea', 'group' => 'Listes', 'default' => 'Aucun événement n’est programmé pour le moment. Le calendrier sera mis à jour dès la validation des prochains rendez-vous.'],
            ['key' => 'empty_past', 'label' => 'Texte si aucune archive', 'type' => 'text', 'group' => 'Listes', 'default' => 'Aucun événement passé à afficher.'],
            ['key' => 'filter_all', 'label' => 'Libellé du filtre « tous »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Tous les types'],
            ['key' => 'calendar_title', 'label' => 'Titre du calendrier', 'type' => 'text', 'group' => 'Listes', 'default' => 'Calendrier du mois'],
            ['key' => 'details_label', 'label' => 'Bouton de détail', 'type' => 'text', 'group' => 'Listes', 'default' => 'Voir le programme'],
            ['key' => 'register_label', 'label' => 'Bouton d’inscription', 'type' => 'text', 'group' => 'Listes', 'default' => 'S’inscrire'],

            ['key' => 'cta_title', 'label' => 'Titre de l’appel à l’action', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Une question sur un événement ?'],
            ['key' => 'cta_text', 'label' => 'Texte de l’appel à l’action', 'type' => 'textarea', 'group' => 'Appel à l’action', 'default' => 'Contactez l’équipe du CREDS pour toute information sur le programme, l’inscription ou une collaboration.'],
            ['key' => 'cta_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Nous contacter'],
        ],
    ];
}

return $result;
