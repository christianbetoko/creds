<?php

// Pages de la rubrique « Partenariats » : une définition éditable par catégorie.
$categories = [
    'universites' => ['Universités', 'Universités', 'Les universités partenaires du CREDS'],
    'centres' => ['Centres', 'Centres de recherche', 'Les centres de recherche partenaires du CREDS'],
    'institutions' => ['Institutions', 'Institutions : ministères et collectivités territoriales', 'Les institutions partenaires du CREDS'],
    'ong' => ['ONG', 'Organisations non gouvernementales', 'Les ONG partenaires du CREDS'],
    'bailleurs' => ['Bailleurs', 'Bailleurs de fonds et organisations internationales', 'Les bailleurs de fonds et organisations internationales partenaires du CREDS'],
    'secteur-prive' => ['Secteur privé', 'Secteur privé', 'Les acteurs du secteur privé partenaires du CREDS'],
    'reseaux' => ['Réseaux', 'Réseaux scientifiques nationaux et internationaux', 'Les réseaux scientifiques nationaux et internationaux du CREDS'],
];

$pages = [];

foreach ($categories as $slug => [$title, $eyebrow, $introTitle]) {
    $pages[$slug] = [
        'title' => $title,
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Partenariats'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => $title],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Rayonnement national et international : une image d’ouverture et de coopération.'],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => $eyebrow],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => $introTitle],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'Le CREDS construit une image d’ouverture et de coopération. Les logos ne sont affichés qu’avec l’autorisation du partenaire, une fois la relation institutionnelle vérifiée.'],

            ['key' => 'types_title', 'label' => 'Titre des types de partenariat', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Formes de partenariat'],
            ['key' => 'list_title', 'label' => 'Titre de la liste', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Nos partenaires'],
            ['key' => 'empty_text', 'label' => 'Texte si aucun partenaire', 'type' => 'textarea', 'group' => 'Partenaires', 'default' => 'La liste des partenaires de cette catégorie sera publiée au fur et à mesure de la vérification des relations institutionnelles.'],
            ['key' => 'website_label', 'label' => 'Libellé du lien vers le site', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Visiter le site'],
            ['key' => 'others_title', 'label' => 'Titre des autres catégories', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Tous nos partenaires'],

            ['key' => 'cta_title', 'label' => 'Titre de l’appel à l’action', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Devenir partenaire'],
            ['key' => 'cta_text', 'label' => 'Texte de l’appel à l’action', 'type' => 'textarea', 'group' => 'Appel à l’action', 'default' => 'Recherche collaborative, partenariats techniques et financiers, prestations d’expertise : construisons ensemble une coopération durable.'],
            ['key' => 'cta_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Devenir partenaire'],
            ['key' => 'form_title', 'label' => 'Titre du formulaire', 'type' => 'text', 'group' => 'Formulaire de partenariat', 'default' => 'Proposer un partenariat'],
            ['key' => 'form_text', 'label' => 'Texte du formulaire', 'type' => 'textarea', 'group' => 'Formulaire de partenariat', 'default' => 'Présentez votre institution et la coopération envisagée. L’Unité partenariats et mobilisation des ressources vous recontactera.'],
        ],
    ];
}

return $pages;
