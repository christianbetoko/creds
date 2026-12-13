<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$highlightItems = [
    ['key' => 'icon', 'label' => 'Icône (remixicon, ex. ri-book-line)', 'type' => 'text'],
    ['key' => 'title', 'label' => 'Titre', 'type' => 'text'],
    ['key' => 'text', 'label' => 'Description', 'type' => 'text'],
];

$h = fn (string $icon, string $title, string $text) => ['icon' => $icon, 'title' => $title, 'text' => $text];

$library = [
    'bibliotheque' => [
        'title' => 'Bibliothèque',
        'subtitle' => 'Un centre de connaissance numérique : rapports, guides, policy briefs, working papers et supports de formation.',
        'eyebrow' => 'Un centre de connaissance numérique',
        'intro_title' => 'La porte d’entrée documentaire du CREDS',
        'intro_text' => 'Retrouvez en un seul endroit les productions du centre et recherchez-les par mot-clé, type de document ou année.',
        'highlights' => [
            $h('ri-file-chart-line', 'Rapports annuels', 'Le rapport annuel, produit scientifique et institutionnel.'),
            $h('ri-flask-line', 'Rapports scientifiques', 'Résultats et synthèses issus des programmes.'),
            $h('ri-book-open-line', 'Guides', 'Guides et outils méthodologiques.'),
            $h('ri-government-line', 'Policy briefs', 'Notes de politique pour la décision publique.'),
            $h('ri-article-line', 'Working papers', 'Travaux en cours soumis à la discussion.'),
            $h('ri-slideshow-line', 'Supports de formation', 'Ressources des écoles, séminaires et formations.'),
        ],
        'band_title' => '',
        'band_text' => '',
        'btn1' => 'Rechercher dans la bibliothèque',
        'btn2' => '',
        'search_placeholder' => 'Rechercher dans la bibliothèque…',
    ],
    'documents' => [
        'title' => 'Documents',
        'subtitle' => 'Documents institutionnels, guides et supports de formation du CREDS.',
        'eyebrow' => 'Documents officiels',
        'intro_title' => 'Documents institutionnels et supports',
        'intro_text' => 'Textes de référence, guides pratiques et supports de formation à télécharger.',
        'highlights' => [
            $h('ri-bank-line', 'Documents institutionnels', 'Textes et documents de référence du centre.'),
            $h('ri-book-open-line', 'Guides', 'Guides et outils méthodologiques.'),
            $h('ri-slideshow-line', 'Supports de formation', 'Ressources pour les formations et séminaires.'),
        ],
        'band_title' => '',
        'band_text' => '',
        'btn1' => 'Parcourir les documents',
        'btn2' => '',
        'search_placeholder' => 'Rechercher un document…',
    ],
    'rapports-annuels' => [
        'title' => 'Rapports annuels',
        'subtitle' => 'Rendre compte des résultats : le rapport annuel du CREDS, produit scientifique et institutionnel.',
        'eyebrow' => 'Rapport annuel & transparence',
        'intro_title' => 'Rendre compte des résultats',
        'intro_text' => 'Chaque rapport annuel présente les activités scientifiques, publications, formations, partenariats, impact et perspectives du centre.',
        'highlights' => [
            $h('ri-flask-line', 'Activités scientifiques', 'Recherches et programmes conduits sur l’année.'),
            $h('ri-article-line', 'Publications', 'Productions scientifiques du centre.'),
            $h('ri-graduation-cap-line', 'Formations', 'Écoles, séminaires et encadrements.'),
            $h('ri-links-line', 'Partenariats', 'Collaborations nouées ou consolidées.'),
            $h('ri-line-chart-line', 'Impact', 'Résultats concrets et indicateurs.'),
            $h('ri-compass-3-line', 'Perspectives', 'Orientations pour l’année à venir.'),
        ],
        'band_title' => 'Transparence',
        'band_text' => 'Les financements et indicateurs sont présentés selon les règles de transparence applicables.',
        'btn1' => 'Télécharger le rapport',
        'btn2' => '',
        'search_placeholder' => 'Rechercher un rapport…',
    ],
    'donnees' => [
        'title' => 'Données',
        'subtitle' => 'La dimension data du CREDS : base de données environnementales, indicateurs et cartographies.',
        'eyebrow' => 'La dimension data du CREDS',
        'intro_title' => 'Transformer les données en actif scientifique',
        'intro_text' => 'La base de données environnementales pour Kinshasa sera publiée progressivement, selon validation.',
        'highlights' => [
            $h('ri-database-2-line', 'Base de données environnementales', 'Pour Kinshasa, à publier progressivement selon validation.'),
            $h('ri-heart-pulse-line', 'Indicateurs de santé environnementale', 'Suivi des déterminants environnementaux de la santé.'),
            $h('ri-map-2-line', 'Cartographies', 'Cartographies environnementales et de risques.'),
            $h('ri-information-line', 'Métadonnées et méthodes', 'Méthodes, sources et métadonnées associées.'),
        ],
        'band_title' => 'Politique d’accès aux données',
        'band_text' => 'Téléchargements ou visualisations interactives selon les droits. Politique d’accès, anonymisation et protection des données.',
        'btn1' => 'Explorer les données',
        'btn2' => 'Voir les cartes',
        'search_placeholder' => 'Rechercher un jeu de données…',
    ],
];

$result = [];

foreach ($library as $slug => $d) {
    $result[$slug] = [
        'title' => $d['title'],
        'fields' => [
            $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Ressources'),
            $f('title', 'Titre de la page', 'text', 'En-tête', $d['title']),
            $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $d['subtitle']),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', $d['eyebrow']),
            $f('intro_title', 'Titre', 'text', 'Introduction', $d['intro_title']),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', $d['intro_text']),
            $f('highlights', 'Rubriques mises en avant', 'repeater', 'Rubriques', $d['highlights'], ['items' => $highlightItems]),
            $f('btn1', 'Bouton principal', 'text', 'Boutons', $d['btn1']),
            $f('btn2', 'Bouton secondaire', 'text', 'Boutons', $d['btn2']),
            $f('catalogue_title', 'Titre du catalogue', 'text', 'Catalogue', 'Catalogue'),
            $f('search_placeholder', 'Texte de la recherche', 'text', 'Catalogue', $d['search_placeholder']),
            $f('filter_all', 'Libellé « tous »', 'text', 'Catalogue', 'Tous'),
            $f('empty_text', 'Texte si aucun document', 'textarea', 'Catalogue', 'Les documents seront publiés prochainement.'),
            $f('band_title', 'Titre du bandeau', 'text', 'Bandeau', $d['band_title']),
            $f('band_text', 'Texte du bandeau', 'textarea', 'Bandeau', $d['band_text']),
            $f('cta_title', 'Titre de l’appel à l’action', 'text', 'Appel à l’action', 'Une question sur nos ressources ?'),
            $f('cta_text', 'Texte', 'textarea', 'Appel à l’action', 'Consultez la FAQ scientifique ou contactez l’équipe du CREDS.'),
            $f('cta_button', 'Bouton', 'text', 'Appel à l’action', 'Nous contacter'),
        ],
    ];
}

$result['newsletter'] = [
    'title' => 'Newsletter',
    'fields' => [
        $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Ressources'),
        $f('title', 'Titre de la page', 'text', 'En-tête', 'Newsletter'),
        $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', 'Recevez les actualités, publications, événements et opportunités du CREDS.'),
        $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Une présence scientifique vivante'),
        $f('intro_title', 'Titre', 'text', 'Introduction', 'Abonnez-vous à la newsletter du CREDS'),
        $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Restez informé des recherches, formations, partenariats, événements et opportunités du centre.'),
        $f('benefits', 'Ce que vous recevrez', 'repeater', 'Contenu', [
            $h('ri-microscope-line', 'Actualités de recherche', 'Les travaux et résultats du centre.'),
            $h('ri-article-line', 'Nouvelles publications', 'Rapports, policy briefs et articles.'),
            $h('ri-calendar-event-line', 'Événements', 'Congrès, séminaires, conférences et webinaires.'),
            $h('ri-briefcase-line', 'Opportunités', 'Bourses, stages, appels et carrières.'),
        ], ['items' => $highlightItems]),
        $f('form_title', 'Titre du formulaire', 'text', 'Formulaire', 'S’abonner'),
        $f('button', 'Bouton', 'text', 'Formulaire', 'S’abonner à la newsletter'),
        $f('success', 'Message de confirmation', 'textarea', 'Formulaire', 'Merci ! Votre abonnement à la newsletter du CREDS est enregistré.'),
        $f('privacy', 'Mention de confidentialité', 'textarea', 'Formulaire', 'Votre adresse e-mail est utilisée uniquement pour l’envoi de la newsletter du CREDS. Vous pouvez vous désabonner à tout moment.'),
    ],
];

$result['faq'] = [
    'title' => 'FAQ',
    'fields' => [
        $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Ressources'),
        $f('title', 'Titre de la page', 'text', 'En-tête', 'FAQ scientifique'),
        $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', 'Les réponses aux questions fréquentes sur le CREDS, ses programmes et ses services.'),
        $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Questions fréquentes'),
        $f('intro_title', 'Titre', 'text', 'Introduction', 'Vous avez une question ?'),
        $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Parcourez les questions fréquentes ou utilisez la recherche.'),
        $f('search_placeholder', 'Texte de la recherche', 'text', 'Liste', 'Rechercher une question…'),
        $f('filter_all', 'Libellé « toutes »', 'text', 'Liste', 'Toutes'),
        $f('empty_text', 'Texte si aucune question', 'textarea', 'Liste', 'Les questions fréquentes seront publiées prochainement.'),
        $f('cta_title', 'Titre de l’appel à l’action', 'text', 'Appel à l’action', 'Vous ne trouvez pas la réponse ?'),
        $f('cta_text', 'Texte', 'textarea', 'Appel à l’action', 'Écrivez-nous, l’équipe du CREDS vous répondra.'),
        $f('cta_button', 'Bouton', 'text', 'Appel à l’action', 'Nous contacter'),
    ],
];

return $result;
