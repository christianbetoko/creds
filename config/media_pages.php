<?php

$bc = ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Actualités & Événements'];

return [
    'medias' => [
        'title' => 'Médias',
        'fields' => [
            $bc,
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Médias'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Communiqués, interviews, vidéos et podcasts : le CREDS dans les médias et la diffusion de ses travaux.'],
            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Une présence scientifique vivante'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Le CREDS prend la parole'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'Informations vérifiables, résultats concrets et visuels authentiques : retrouvez les communiqués, interviews, vidéos et podcasts du CREDS.'],
            ['key' => 'filter_all', 'label' => 'Libellé du filtre « tout »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Tout'],
            ['key' => 'featured_label', 'label' => 'Libellé « à la une »', 'type' => 'text', 'group' => 'Listes', 'default' => 'À la une'],
            ['key' => 'empty_text', 'label' => 'Texte si aucun contenu', 'type' => 'textarea', 'group' => 'Listes', 'default' => 'Les contenus médias seront publiés prochainement.'],
            ['key' => 'cta_title', 'label' => 'Titre de l’appel à l’action', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Restez informé des travaux du CREDS'],
            ['key' => 'cta_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Appel à l’action', 'default' => 'Consultez toutes les actualités du centre ou contactez notre unité de communication et valorisation scientifique.'],
            ['key' => 'cta_button', 'label' => 'Bouton principal', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Voir toutes les actualités'],
            ['key' => 'cta_button2', 'label' => 'Bouton secondaire', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Nous contacter'],
        ],
    ],
    'galerie' => [
        'title' => 'Galerie',
        'fields' => [
            $bc,
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Galerie'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'La photothèque du CREDS : photos et vidéos de nos activités, congrès et rencontres scientifiques.'],
            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Photothèque'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Le CREDS en images'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'Des visuels authentiques de la vie du centre : événements, équipes, terrain et partenariats.'],
            ['key' => 'all_albums', 'label' => 'Libellé « tous les albums »', 'type' => 'text', 'group' => 'Listes', 'default' => 'Tous les albums'],
            ['key' => 'videos_title', 'label' => 'Titre de la section vidéos', 'type' => 'text', 'group' => 'Listes', 'default' => 'Vidéos'],
            ['key' => 'empty_text', 'label' => 'Texte si aucun album', 'type' => 'textarea', 'group' => 'Listes', 'default' => 'Les albums photos et vidéos seront publiés prochainement.'],
            ['key' => 'cta_title', 'label' => 'Titre de l’appel à l’action', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Un événement à couvrir ?'],
            ['key' => 'cta_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Appel à l’action', 'default' => 'Découvrez l’agenda du CREDS et ses prochains rendez-vous scientifiques.'],
            ['key' => 'cta_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Appel à l’action', 'default' => 'Voir l’agenda'],
        ],
    ],
];
