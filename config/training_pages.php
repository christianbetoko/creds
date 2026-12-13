<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$topic = fn (string $icon, string $name, string $text = '') => ['icon' => $icon, 'name' => $name, 'text' => $text];

$technical = [
    $topic('ri-leaf-line', 'EIES', 'Études d’impact environnemental et social.'),
    $topic('ri-shield-star-line', 'Sauvegardes', 'Sauvegardes environnementales et sociales.'),
    $topic('ri-recycle-line', 'Déchets', 'Gestion durable des déchets.'),
    $topic('ri-government-line', 'Gouvernance', 'Gouvernance environnementale.'),
    $topic('ri-cloud-line', 'Certification carbone', 'Approches et méthodes.'),
    $topic('ri-alert-line', 'Risques', 'Analyse et gestion des risques.'),
    $topic('ri-microscope-line', 'Analyses', 'Méthodes d’analyse.'),
    $topic('ri-group-line', 'Mobilisation communautaire', 'Participation des communautés.'),
];

$youth = [
    $topic('ri-map-pin-user-line', 'Écoles de terrain'),
    $topic('ri-cup-line', 'Café méthodologique'),
    $topic('ri-team-line', 'Réseau national de jeunes chercheurs'),
    $topic('ri-user-heart-line', 'Mentorat'),
    $topic('ri-user-star-line', 'Stages'),
    $topic('ri-medal-line', 'Fellowships / chercheurs invités', 'À développer.'),
    $topic('ri-graduation-cap-line', 'Accompagnement des mémoires et thèses', 'Selon les règles de l’UNIKIN.'),
];

$pages = [
    'formations' => ['Formations', 'Former une nouvelle génération', 'Une page centrale pour les étudiants, professionnels, décideurs et chercheurs.', 'Ateliers méthodologiques, séminaires scientifiques, écoles de terrain, formations certifiantes et webinaires : le catalogue du CREDS.', 'Formations techniques', $technical, ['Voir le catalogue', '#catalogue']],
    'certificats' => ['Certificats', 'Formations certifiantes', 'Des parcours certifiants pour monter en compétence.', 'Des formations certifiantes à destination des professionnels, des décideurs et des chercheurs.', 'Domaines de formation', $technical, ['Voir le catalogue', '#catalogue']],
    'mentorat' => ['Mentorat', 'Écoles de terrain, mentorat & jeunes chercheurs', 'Une trajectoire de développement scientifique.', 'Le renforcement des capacités a une vraie identité au CREDS : accompagnement, réseau et opportunités pour la relève scientifique.', 'Trajectoire des jeunes chercheurs', $youth, ['Opportunités pour jeunes chercheurs', '/stages']],
    'ateliers' => ['Ateliers', 'Ateliers méthodologiques', 'Des ateliers pour approfondir les méthodes de recherche.', 'Ateliers méthodologiques et techniques ouverts aux étudiants, chercheurs et professionnels.', '', [], ['Voir le catalogue', '#catalogue']],
    'seminaires' => ['Séminaires', 'Séminaires scientifiques', 'Des séminaires pour partager et discuter les travaux de recherche.', 'Séminaires scientifiques et conférences publiques organisés par le CREDS.', '', [], ['Voir le catalogue', '#catalogue']],
    'ecoles-terrain' => ['Écoles de terrain', 'Écoles de terrain', 'Apprendre la recherche directement sur le terrain.', 'Les écoles de terrain forment une nouvelle génération de chercheurs par la pratique.', 'Trajectoire des jeunes chercheurs', $youth, ['Opportunités pour jeunes chercheurs', '/stages']],
    'webinaires' => ['Webinaires', 'Webinaires nationaux et internationaux', 'Des échanges en ligne ouverts à un large public.', 'Webinaires nationaux et internationaux pour partager les résultats et les méthodes du CREDS.', '', [], ['Voir le catalogue', '#catalogue']],
];

$result = [];

foreach ($pages as $slug => [$title, $heading, $subtitle, $intro, $topicsTitle, $topics, $button]) {
    $result[$slug] = [
        'title' => $title,
        'fields' => [
            $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Formation'),
            $f('title', 'Titre de la page', 'text', 'En-tête', $title),
            $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $subtitle),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Formation & parcours'),
            $f('intro_title', 'Titre', 'text', 'Introduction', $heading),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', $intro),
            $f('topics_title', 'Titre de la liste des thèmes', 'text', 'Thèmes', $topicsTitle),
            $f('topics', 'Thèmes', 'repeater', 'Thèmes', $topics, ['items' => [
                ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Titre', 'type' => 'text'],
                ['key' => 'text', 'label' => 'Description', 'type' => 'text'],
            ]]),
            $f('catalog_title', 'Titre « à venir »', 'text', 'Catalogue', 'Sessions à venir'),
            $f('past_title', 'Titre « passées »', 'text', 'Catalogue', 'Sessions passées'),
            $f('empty_text', 'Texte si aucune session', 'textarea', 'Catalogue', 'Aucune session n’est programmée pour le moment. Abonnez-vous à la newsletter pour être informé.'),
            $f('search_placeholder', 'Texte de la recherche', 'text', 'Catalogue', 'Rechercher une formation…'),
            $f('btn_label', 'Bouton principal — texte', 'text', 'Boutons', $button[0]),
            $f('btn_url', 'Bouton principal — lien', 'text', 'Boutons', $button[1]),
            $f('cta_title', 'Appel à l’action — titre', 'text', 'Appel à l’action', 'Ne manquez aucune session'),
            $f('cta_text', 'Appel à l’action — texte', 'textarea', 'Appel à l’action', 'Abonnez-vous à la newsletter pour recevoir les prochaines formations du CREDS.'),
            $f('cta_button', 'Appel à l’action — bouton', 'text', 'Appel à l’action', 'S’abonner à la newsletter'),
        ],
    ];
}

return $result;
