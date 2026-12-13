<?php

/*
 | Pages institutionnelles complémentaires du cahier des charges :
 | Pertinence pour la RDC (PAGE 08), Conseil scientifique (PAGE 10), Impact (PAGES 26 et 40),
 | Mobilisation des ressources (PAGE 28), Rapport annuel & transparence (PAGE 32).
 | Textes modifiables dans Filament (Pages statiques), comme les autres pages.
 */

$head = fn (string $section, string $title, string $subtitle) => [
    ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => $section],
    ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => $title],
    ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => $subtitle],
];

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra
);

$cards = ['items' => [
    ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
    ['key' => 'name', 'label' => 'Titre', 'type' => 'text', 'required' => true],
    ['key' => 'text', 'label' => 'Texte', 'type' => 'textarea'],
]];

$card = fn (string $icon, string $name, string $text) => ['icon' => $icon, 'name' => $name, 'text' => $text];

return [
    'pertinence-rdc' => [
        'title' => 'Pertinence pour la RDC',
        'fields' => array_merge($head('Le CREDS', 'Pertinence pour la RDC', 'Pourquoi le CREDS ? La valeur ajoutée nationale d’un centre de recherche interdisciplinaire.'), [
            $f('intro_image', 'Photo', 'image', 'Introduction', 'assets/images/creds/equipe-unikin.jpg'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Pourquoi le CREDS ?'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Répondre aux défis environnementaux et sociaux de la RDC'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'La République démocratique du Congo fait face à des défis majeurs : urbanisation rapide, gestion des déchets, pollution, changements climatiques, pression sur les ressources naturelles et vulnérabilités sociales. Le CREDS mobilise la recherche interdisciplinaire pour éclairer ces enjeux et accompagner des réponses durables, au plus près des territoires et des communautés.'),
            $f('points_title', 'Titre', 'text', 'Valeur ajoutée', 'La valeur ajoutée du CREDS'),
            $f('points', 'Points forts', 'repeater', 'Valeur ajoutée', [
                $card('ri-earth-line', 'Réponse aux défis nationaux', 'Une recherche orientée vers les défis environnementaux et sociaux de la RDC.'),
                $card('ri-links-line', 'Approche interdisciplinaire', 'Environnement, social, économie, culture et communautés étudiés ensemble.'),
                $card('ri-plant-line', 'Patrimoine écologique et données', 'Valorisation du patrimoine écologique et production de données scientifiques.'),
                $card('ri-community-line', 'Savoirs locaux et communautés', 'Prise en compte des savoirs endogènes et participation des communautés.'),
                $card('ri-graduation-cap-line', 'Renforcement des capacités', 'Formation des étudiants, professionnels, décideurs et jeunes chercheurs.'),
                $card('ri-hand-heart-line', 'Service à la communauté', 'Recherche-action, expertise et sensibilisation au service des populations.'),
                $card('ri-global-line', 'Rayonnement scientifique', 'Une visibilité nationale et internationale de la recherche congolaise.'),
            ], $cards),
            $f('cta_title', 'Titre', 'text', 'Pied de page', 'Découvrir nos programmes scientifiques'),
            $f('cta_text', 'Texte', 'textarea', 'Pied de page', 'Huit programmes traduisent cette ambition en projets de recherche concrets.'),
            $f('cta_button', 'Bouton', 'text', 'Pied de page', 'Découvrir nos programmes scientifiques'),
        ]),
    ],

    'conseil-scientifique' => [
        'title' => 'Conseil scientifique',
        'fields' => array_merge($head('Gouvernance', 'Conseil scientifique', 'Scientific Advisory Board : orientation, conseil et évaluation scientifique de haut niveau.'), [
            $f('mandate_eyebrow', 'Étiquette', 'text', 'Mandat', 'Mandat'),
            $f('mandate_title', 'Titre', 'text', 'Mandat', 'Une instance d’orientation et d’évaluation'),
            $f('mandate_text', 'Texte', 'textarea', 'Mandat', 'Le Conseil scientifique est une instance rattachée à la Direction du CREDS, chargée de fournir une orientation, un conseil et une évaluation scientifique de haut niveau. Il ne se substitue ni à la Direction ni à la coordination quotidienne des programmes.'),
            $f('attributions_title', 'Titre', 'text', 'Mandat', 'Attributions'),
            $f('attributions', 'Attributions (une par ligne)', 'textarea', 'Mandat', "Avis sur la stratégie scientifique\nExamen des priorités et des programmes\nAppréciation des résultats scientifiques\nRecommandations sur les partenariats scientifiques\nAvis sur les grandes initiatives scientifiques\nContribution à l’évaluation annuelle"),
            $f('functioning', 'Composition, nomination, durée des mandats, fréquence des réunions', 'textarea', 'Mandat', 'Composition, modalités de nomination, durée des mandats et fréquence des réunions : à définir et valider dans les textes institutionnels compétents de l’Université de Kinshasa.'),
            $f('members_title', 'Titre', 'text', 'Membres', 'Membres du Conseil scientifique'),
            $f('members_empty', 'Texte si aucun membre', 'textarea', 'Membres', 'La composition du Conseil scientifique sera publiée après validation institutionnelle.'),
            $f('compare_title', 'Titre', 'text', 'Conseil ou Comité ?', 'Conseil scientifique ou Comité scientifique ?'),
            $f('compare_council', 'Le Conseil scientifique', 'textarea', 'Conseil ou Comité ?', 'Conseille et évalue au niveau stratégique : orientations, priorités, appréciation des résultats.'),
            $f('compare_committee', 'Le Comité scientifique', 'textarea', 'Conseil ou Comité ?', 'Coordonne et programme au niveau opérationnel : suivi des programmes, examen des protocoles, qualité des productions.'),
            $f('updated_note', 'Mention de mise à jour', 'text', 'Pied de page', 'Composition et mandats publiés après validation institutionnelle.'),
            $f('cta_title', 'Titre', 'text', 'Pied de page', 'Devenir membre ou expert associé'),
            $f('cta_text', 'Texte', 'textarea', 'Pied de page', 'Vous souhaitez contribuer à l’orientation scientifique du CREDS ? Faites-vous connaître.'),
            $f('cta_button', 'Bouton', 'text', 'Pied de page', 'Devenir membre / expert associé'),
        ]),
    ],

    'impact' => [
        'title' => 'Impact',
        'fields' => array_merge($head('Expertise & Impact', 'Impact', 'Mesurer ce que produit le CREDS : résultats scientifiques, académiques, communautaires, institutionnels et politiques.'), [
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Mesurer ce que produit le CREDS'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Des résultats vérifiables, suivis dans la durée'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Le CREDS rend compte de ses résultats à ses partenaires, à l’Université de Kinshasa et aux communautés. Les indicateurs ci-dessous sont alimentés régulièrement et accompagnés de leur date de référence.'),
            $f('domains_title', 'Titre', 'text', 'Domaines d’impact', 'Cinq dimensions de l’impact'),
            $f('domains', 'Domaines', 'repeater', 'Domaines d’impact', [
                $card('ri-microscope-line', 'Impact scientifique', 'Publications, projets et collaborations scientifiques.'),
                $card('ri-graduation-cap-line', 'Impact académique', 'Personnes formées, jeunes chercheurs accompagnés.'),
                $card('ri-community-line', 'Impact communautaire', 'Communautés accompagnées, actions de sensibilisation, projets locaux soutenus.'),
                $card('ri-building-line', 'Impact institutionnel', 'Partenariats, conventions, expertise mobilisée.'),
                $card('ri-government-line', 'Impact politique', 'Recommandations et politiques publiques éclairées par la recherche.'),
            ], $cards),
            $f('live_title', 'Titre', 'text', 'Indicateurs automatiques', 'Le CREDS en chiffres'),
            $f('live_note', 'Mention', 'text', 'Indicateurs automatiques', 'Calculés automatiquement à partir des contenus publiés sur ce site.'),
            $f('indicators_title', 'Titre', 'text', 'Indicateurs du programme', 'Tableau de bord des indicateurs'),
            $f('indicators_text', 'Texte', 'textarea', 'Indicateurs du programme', 'Indicateurs du programme d’action 2026–2030, renseignés et validés par l’Unité de suivi-évaluation scientifique.'),
            $f('indicators', 'Indicateurs vérifiés', 'repeater', 'Indicateurs du programme', [], ['items' => [
                ['key' => 'domain', 'label' => 'Domaine (Scientifique, Formation, Communautaire, Institutionnel, Numérique, Impact)', 'type' => 'text', 'required' => true],
                ['key' => 'name', 'label' => 'Indicateur', 'type' => 'text', 'required' => true],
                ['key' => 'value', 'label' => 'Valeur', 'type' => 'text', 'required' => true],
                ['key' => 'year', 'label' => 'Année de référence', 'type' => 'text'],
            ]]),
            $f('indicators_empty', 'Texte si aucun indicateur', 'textarea', 'Indicateurs du programme', 'Les indicateurs validés du programme d’action seront publiés avec le premier rapport annuel.'),
            $f('stories_title', 'Titre', 'text', 'Histoires d’impact', 'Histoires d’impact'),
            $f('cta_title', 'Titre', 'text', 'Pied de page', 'Rapport annuel'),
            $f('cta_text', 'Texte', 'textarea', 'Pied de page', 'Retrouvez le détail des activités, résultats et perspectives du CREDS dans le rapport annuel.'),
            $f('cta_button', 'Bouton', 'text', 'Pied de page', 'Télécharger le rapport annuel'),
        ]),
    ],

    'mobilisation-ressources' => [
        'title' => 'Mobilisation des ressources',
        'fields' => array_merge($head('Partenariats', 'Mobilisation des ressources', 'Financer la recherche et la durabilité du CREDS.'), [
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Programme d’action 2026–2030'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Financer la recherche et la durabilité'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Le programme d’action 2026–2030 prévoit des projets financés, des prestations d’expertise, des partenariats techniques et financiers et des mécanismes de financement durable. L’Unité partenariats et mobilisation des ressources coordonne ces démarches.'),
            $f('mechanisms_title', 'Titre', 'text', 'Mécanismes', 'Nos leviers de financement'),
            $f('mechanisms', 'Mécanismes', 'repeater', 'Mécanismes', [
                $card('ri-lightbulb-flash-line', 'Appels à projets', 'Réponse aux appels nationaux et internationaux.'),
                $card('ri-radar-line', 'Veille sur les financements', 'Identification continue des opportunités de financement.'),
                $card('ri-draft-line', 'Montage de projets', 'Appui à la conception et à la rédaction des propositions.'),
                $card('ri-team-line', 'Recherche collaborative', 'Partenariats de recherche avec universités et centres.'),
                $card('ri-briefcase-4-line', 'Prestations d’expertise', 'Études, audits et évaluations au service des institutions.'),
                $card('ri-recycle-line', 'Financement durable', 'Mécanismes pérennes pour la continuité des activités.'),
            ], $cards),
            $f('procedures_note', 'Procédures internes', 'textarea', 'Mécanismes', 'Les procédures internes de gestion des financements seront publiées après validation.'),
            $f('calls_title', 'Titre', 'text', 'Appels ouverts', 'Appels à projets ouverts'),
            $f('calls_empty', 'Texte si aucun appel', 'textarea', 'Appels ouverts', 'Aucun appel à projets n’est ouvert actuellement.'),
            $f('form_title', 'Titre', 'text', 'Formulaire', 'Proposer un financement'),
            $f('form_text', 'Texte', 'textarea', 'Formulaire', 'Bailleurs, fondations, institutions ou entreprises : présentez votre proposition, l’Unité partenariats et mobilisation des ressources vous recontactera.'),
        ]),
    ],

    'rapport-annuel' => [
        'title' => 'Rapport annuel & transparence',
        'fields' => array_merge($head('Ressources', 'Rapport annuel & transparence', 'Rendre compte des résultats du CREDS.'), [
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Rendre compte'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Le rapport annuel, produit scientifique et institutionnel'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Chaque année, le CREDS publie un rapport présentant ses activités scientifiques, ses publications, ses formations, ses partenariats, ses financements et indicateurs selon les règles de transparence, son impact et ses perspectives.'),
            $f('contents_title', 'Titre', 'text', 'Contenu du rapport', 'Ce que contient le rapport'),
            $f('contents', 'Rubriques (une par ligne)', 'textarea', 'Contenu du rapport', "Activités scientifiques\nPublications\nFormations\nPartenariats\nFinancements et indicateurs\nImpact\nPerspectives"),
            $f('reports_title', 'Titre', 'text', 'Rapports', 'Rapports annuels'),
            $f('reports_empty', 'Texte si aucun rapport', 'textarea', 'Rapports', 'Le premier rapport annuel sera publié à l’issue de l’exercice en cours.'),
            $f('transparency_title', 'Titre', 'text', 'Transparence', 'Engagements de transparence'),
            $f('transparency', 'Engagements (un par ligne)', 'textarea', 'Transparence', "Publication des chiffres clés avec leur année de référence\nDate de mise à jour affichée pour les informations sensibles\nArchivage des versions importantes des documents scientifiques\nPublication des indicateurs du programme d’action"),
        ]),
    ],
];
