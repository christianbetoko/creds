<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$pages = [
    'bourses' => ['Bourses', 'Bourses', 'Bourses d’études et de recherche pour les jeunes chercheurs et étudiants.'],
    'stages' => ['Stages', 'Stages', 'Stages au sein des programmes et équipes du CREDS.'],
    'fellowships' => ['Fellowships', 'Fellowships', 'Fellowships et programmes d’accueil de chercheurs.'],
    'appels-projets' => ['Appels à projets', 'Appels à projets', 'Appels à projets de recherche et de partenariat.'],
    'appels-communications' => ['Appels à communications', 'Appels à communications', 'Appels à communications pour les congrès, colloques et revues.'],
    'carrieres' => ['Carrières', 'Postes et recrutement', 'Postes et recrutements ouverts, lorsqu’ils sont disponibles.'],
];

$result = [];

foreach ($pages as $slug => [$title, $heading, $subtitle]) {
    $result[$slug] = [
        'title' => $title,
        'fields' => [
            $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Opportunités & Carrières'),
            $f('title', 'Titre de la page', 'text', 'En-tête', $title),
            $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $subtitle),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Attirer les talents'),
            $f('intro_title', 'Titre', 'text', 'Introduction', $heading),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Bourses, stages, appels et carrières : découvrez les opportunités offertes aux jeunes chercheurs et aux talents qui souhaitent rejoindre le CREDS.'),
            $f('open_title', 'Titre « en cours »', 'text', 'Liste', 'Opportunités en cours'),
            $f('closed_title', 'Titre « clôturées »', 'text', 'Liste', 'Opportunités clôturées'),
            $f('empty_text', 'Texte si aucune opportunité', 'textarea', 'Liste', 'Aucune opportunité n’est ouverte pour le moment. Revenez bientôt ou abonnez-vous à la newsletter.'),
            $f('search_placeholder', 'Texte de la recherche', 'text', 'Liste', 'Rechercher une opportunité…'),
            $f('filter_all', 'Libellé « toutes »', 'text', 'Liste', 'Toutes'),
            $f('cta_title', 'Titre de l’appel à l’action', 'text', 'Appel à l’action', 'Ne manquez aucune opportunité'),
            $f('cta_text', 'Texte', 'textarea', 'Appel à l’action', 'Abonnez-vous à la newsletter pour recevoir les nouvelles opportunités du CREDS.'),
            $f('cta_button', 'Bouton', 'text', 'Appel à l’action', 'S’abonner à la newsletter'),
        ],
    ];
}

return $result;
