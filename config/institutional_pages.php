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
                $card('ri-earth-line', 'Une réponse scientifique aux défis environnementaux et sociaux du pays', 'Le CREDS s’inscrit dans une dynamique scientifique et citoyenne répondant aux défis majeurs de la RDC en matière d’environnement, de développement humain et de gouvernance durable des ressources naturelles. Face au changement climatique, à la pression croissante sur les écosystèmes, à l’urbanisation accélérée et aux inégalités sociales, il se positionne comme un cadre scientifique capable de produire des connaissances utiles à la transformation durable de la société congolaise.'),
                $card('ri-links-line', 'Une approche interdisciplinaire au service du développement durable', 'En réunissant les sciences de l’environnement, les sciences sociales et les dimensions économiques, culturelles et communautaires du développement, le Centre analyse les problèmes environnementaux dans toute leur complexité. Il dépasse une vision strictement technique pour prendre en compte les réalités sociales, les modes de vie, la justice sociale et le développement économique : la durabilité exige d’articuler préservation des ressources et amélioration des conditions de vie.'),
                $card('ri-plant-line', 'La valorisation du patrimoine écologique de la RDC', 'La RDC possède l’un des patrimoines écologiques les plus importants du monde : forêts tropicales, biodiversité exceptionnelle, ressources hydriques considérables. Ces richesses restent menacées par l’exploitation non durable, la déforestation, la pollution, les changements climatiques et la faiblesse des mécanismes de gestion. Le CREDS contribue à produire des données fiables pour éclairer les politiques de conservation, de restauration des écosystèmes et d’adaptation climatique.'),
                $card('ri-community-line', 'La prise en compte des savoirs locaux et des communautés', 'Le Centre valorise les savoirs endogènes et les connaissances locales, car de nombreuses communautés disposent de pratiques traditionnelles de gestion des ressources naturelles utiles à la protection de l’environnement. Il promeut une recherche participative associant communautés, chercheurs, décideurs et acteurs de terrain pour trouver des solutions adaptées aux réalités congolaises.'),
                $card('ri-graduation-cap-line', 'Le renforcement des capacités par la formation', 'Le développement durable exige des compétences nouvelles, capables d’intégrer les dimensions écologiques, sociales et économiques dans la décision. Par ses formations, ateliers, conférences et programmes interdisciplinaires, le CREDS renforce les capacités des étudiants, des professionnels, des institutions publiques et de la société civile, et favorise une culture scientifique et environnementale.'),
                $card('ri-hand-heart-line', 'Une recherche orientée vers le service à la communauté', 'Le CREDS met la recherche au service des besoins concrets de la population. Par la sensibilisation, l’accompagnement technique et le conseil, il soutient les initiatives locales de gestion durable des ressources, de réduction des risques environnementaux et d’activités économiques respectueuses de l’environnement, et renforce le dialogue entre institutions, communautés, ONG et secteur privé.'),
                $card('ri-global-line', 'Un instrument de rayonnement scientifique national et international', 'Le CREDS ambitionne de devenir une structure de référence contribuant au rayonnement scientifique de la RDC sur les questions environnementales et sociales. Ses collaborations nationales et internationales favorisent les échanges scientifiques, la mobilisation des expertises et la participation du pays aux grands débats sur l’environnement, le climat et le développement durable.'),
            ], $cards),
            $f('conclusion', 'Conclusion', 'textarea', 'Valeur ajoutée', 'Ainsi, le CREDS apparaît comme une initiative scientifique pertinente et stratégique pour la République démocratique du Congo : il contribue à la recherche de solutions durables conciliant protection de l’environnement, progrès social et développement économique, au bénéfice des générations présentes et futures.'),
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
    'programme-action' => [
        'title' => 'Programme d’action 2026–2030',
        'fields' => array_merge($head('Le CREDS', 'Programme d’action 2026–2030', 'Le cadre stratégique et opérationnel du CREDS pour la période 2026–2030.'), [
            $f('intro_image', 'Photo', 'image', 'Introduction', 'assets/images/creds/cafe-methodologique.jpg'),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Cadre stratégique'),
            $f('intro_title', 'Titre', 'text', 'Introduction', 'Faire du CREDS un centre d’excellence scientifique'),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Le présent programme d’action constitue le cadre stratégique et opérationnel du CREDS pour la période 2026–2030. Il vise à transformer le Centre en un centre d’excellence scientifique capable de contribuer durablement à la résolution des problèmes environnementaux et sociaux de la République démocratique du Congo.'),
            $f('vision_text', 'Vision', 'textarea', 'Vision et mission', 'Devenir un centre de référence national et international dans la recherche interdisciplinaire sur l’environnement, le développement social et la durabilité, au service des communautés congolaises et du développement durable.'),
            $f('mission_text', 'Mission', 'textarea', 'Vision et mission', 'Produire des connaissances scientifiques, former des compétences, accompagner les politiques publiques et promouvoir des solutions durables conciliant protection de l’environnement, justice sociale et développement économique.'),
            $f('axes_title', 'Titre', 'text', 'Axes stratégiques', 'Cinq axes stratégiques'),
            $f('axes', 'Axes stratégiques', 'repeater', 'Axes stratégiques', [
                ['icon' => 'ri-flask-line', 'name' => 'Recherche scientifique et innovation', 'objective' => 'Développer une recherche interdisciplinaire appliquée répondant aux défis environnementaux et sociaux de la RDC.', 'actions' => "Mise en œuvre des huit programmes scientifiques du CREDS\nCréation d’équipes interdisciplinaires de recherche\nÉlaboration de protocoles scientifiques\nOrganisation d’écoles de terrain\nEnquêtes qualitatives et quantitatives\nBases de données environnementales et sociales\nCartographies environnementales\nArticles scientifiques et ouvrages collectifs", 'results' => "6 à 10 articles scientifiques par an\nUn ouvrage collectif annuel\nRapports scientifiques thématiques\nBase de données environnementales pour Kinshasa\nIndicateurs de santé environnementale"],
                ['icon' => 'ri-graduation-cap-line', 'name' => 'Formation et renforcement des capacités', 'objective' => 'Former une nouvelle génération de chercheurs, professionnels et décideurs capables d’intégrer les enjeux environnementaux et sociaux dans les politiques et projets de développement.', 'actions' => "Ateliers méthodologiques, séminaires scientifiques et conférences publiques\nÉcoles de terrain et formations certifiantes\nWebinaires nationaux et internationaux\nFormations techniques : études d’impact, sauvegardes environnementales et sociales, gestion des déchets\nGouvernance environnementale, certification carbone et cartographie des risques\nAnalyse statistique et qualitative, mobilisation communautaire", 'results' => "Formation annuelle de chercheurs et d’étudiants\nCapacités renforcées des administrations publiques\nCompétences locales en expertise environnementale\nUn réseau national de jeunes chercheurs"],
                ['icon' => 'ri-hand-heart-line', 'name' => 'Service à la communauté et expertise', 'objective' => 'Mettre la recherche scientifique au service des besoins des communautés et des politiques publiques.', 'actions' => "Appui aux initiatives locales d’assainissement et aux organisations communautaires\nSensibilisation environnementale dans les communes et promotion de l’entrepreneuriat vert\nAudits et études d’impact environnemental et social\nPlans de réinstallation et plans de gestion environnementale\nMécanismes de gestion des plaintes et accompagnement à la certification carbone\nNotes politiques, recommandations scientifiques et appui aux institutions publiques", 'results' => "Meilleures pratiques locales de gestion environnementale\nDialogue renforcé entre communautés et institutions\nContribution scientifique aux politiques publiques nationales\nRéduction des risques environnementaux et sanitaires"],
                ['icon' => 'ri-government-line', 'name' => 'Gouvernance institutionnelle et partenariats', 'objective' => 'Renforcer la gouvernance scientifique et institutionnelle du CREDS afin d’assurer sa crédibilité et sa durabilité.', 'actions' => "Création d’un comité scientifique et d’un comité de suivi-évaluation\nCréation d’un comité d’éthique\nCellule de mobilisation des partenariats et unité de communication scientifique\nCollaborations avec universités, centres de recherche, ministères et collectivités territoriales\nCollaborations avec ONG, bailleurs, organisations internationales et secteur privé", 'results' => "Conventions de partenariat signées\nParticipation à des réseaux scientifiques internationaux\nVisibilité scientifique renforcée\nGouvernance institutionnelle améliorée"],
                ['icon' => 'ri-megaphone-line', 'name' => 'Valorisation scientifique et mobilisation des ressources', 'objective' => 'Assurer la diffusion des connaissances produites et garantir la viabilité financière du Centre.', 'actions' => "Congrès scientifique annuel et publication des actes\nCréation d’une revue scientifique du CREDS\nDiffusion des résultats auprès des décideurs et des communautés\nPlateforme numérique scientifique\nProjets financés, prestations d’expertise et partenariats techniques et financiers\nProgrammes de recherche collaborative et mécanismes de financement durable", 'results' => "Financements scientifiques en hausse\nPérennisation des activités du Centre\nRayonnement scientifique national et international\nDavantage de publications scientifiques"],
            ], ['items' => [
                ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Axe', 'type' => 'text', 'required' => true],
                ['key' => 'objective', 'label' => 'Objectif stratégique', 'type' => 'textarea'],
                ['key' => 'actions', 'label' => 'Actions prioritaires (une par ligne)', 'type' => 'textarea'],
                ['key' => 'results', 'label' => 'Résultats attendus (un par ligne)', 'type' => 'textarea'],
            ]]),
            $f('plan_title', 'Titre', 'text', 'Plan opérationnel', 'Plan d’action opérationnel 2026'),
            $f('plan', 'Étapes', 'repeater', 'Plan opérationnel', [
                ['period' => 'Juin 2026', 'name' => 'Lancement opérationnel', 'items' => "Réunion inaugurale des programmes scientifiques\nStructuration des équipes\nConférence publique du 5 juin\nDébut des enquêtes de terrain\nLancement des working papers"],
                ['period' => 'Juillet – août 2026', 'name' => 'Collecte et analyses', 'items' => "Écoles de terrain\nCollecte des données\nSéminaires interdisciplinaires\nAnalyses statistiques et qualitatives\nPremières soumissions scientifiques"],
                ['period' => 'Septembre – octobre 2026', 'name' => 'Gouvernance et climat', 'items' => "Études sur les conflits sociaux\nTravaux sur les inondations et les vulnérabilités\nCartographie des risques\nDébut de l’ouvrage collectif"],
                ['period' => 'Novembre – décembre 2026', 'name' => 'Valorisation scientifique', 'items' => "Finalisation des publications\nCongrès scientifique annuel\nPublication de l’ouvrage collectif\nÉvaluation scientifique annuelle"],
            ], ['items' => [
                ['key' => 'period', 'label' => 'Période', 'type' => 'text', 'required' => true],
                ['key' => 'name', 'label' => 'Titre', 'type' => 'text', 'required' => true],
                ['key' => 'items', 'label' => 'Activités (une par ligne)', 'type' => 'textarea'],
            ]]),
            $f('indicators_title', 'Titre', 'text', 'Indicateurs', 'Indicateurs de performance'),
            $f('indicators', 'Familles d’indicateurs', 'repeater', 'Indicateurs', [
                ['name' => 'Indicateurs scientifiques', 'items' => "Nombre d’articles publiés\nNombre de rapports scientifiques\nNombre de projets de recherche réalisés\nNombre de conférences organisées"],
                ['name' => 'Indicateurs de formation', 'items' => "Nombre de personnes formées\nNombre d’écoles de terrain\nNombre d’ateliers méthodologiques"],
                ['name' => 'Indicateurs communautaires', 'items' => "Nombre d’actions de sensibilisation\nNombre de communautés accompagnées\nNombre de projets locaux soutenus"],
                ['name' => 'Indicateurs institutionnels', 'items' => "Nombre de partenariats signés\nVolume des financements mobilisés\nParticipation à des réseaux scientifiques"],
            ], ['items' => [
                ['key' => 'name', 'label' => 'Famille', 'type' => 'text', 'required' => true],
                ['key' => 'items', 'label' => 'Indicateurs (un par ligne)', 'type' => 'textarea'],
            ]]),
            $f('impacts_title', 'Titre', 'text', 'Impacts', 'Impacts attendus en RDC'),
            $f('impacts', 'Impacts (un par ligne)', 'textarea', 'Impacts', "Améliorer la gouvernance environnementale\nRenforcer les capacités scientifiques nationales\nRéduire les risques environnementaux urbains\nPromouvoir des politiques publiques fondées sur des données scientifiques\nRenforcer la participation citoyenne\nAméliorer la gestion durable des ressources naturelles\nSoutenir la résilience climatique des communautés\nValoriser les savoirs endogènes congolais\nPromouvoir le développement durable en RDC"),
            $f('conclusion', 'Conclusion', 'textarea', 'Impacts', 'Le programme d’action du CREDS constitue une réponse scientifique, sociale et institutionnelle aux défis environnementaux et sociaux de la RDC. À travers une approche interdisciplinaire, participative et orientée vers l’action, le CREDS ambitionne de devenir un acteur stratégique du développement durable, de la production scientifique et de l’innovation sociale au bénéfice des générations présentes et futures.'),
            $f('cta_title', 'Titre', 'text', 'Pied de page', 'Découvrir nos programmes scientifiques'),
            $f('cta_text', 'Texte', 'textarea', 'Pied de page', 'Huit programmes scientifiques traduisent ce programme d’action en projets de recherche concrets.'),
            $f('cta_button', 'Bouton', 'text', 'Pied de page', 'Découvrir nos programmes scientifiques'),
        ]),
    ],
];
