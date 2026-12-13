<?php

/*
 | Pages statiques dont les textes et images sont modifiables dans Filament
 | (Contenus > Pages statiques). Chaque champ a une valeur par défaut qui
 | s'affiche tant qu'aucune modification n'est enregistrée.
 | Types : text, textarea, image, repeater (avec 'items' => [[key,label,type]]).
 */
return [
    'presentation' => [
        'title' => 'Présentation',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Présentation'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Identité institutionnelle du Centre de Recherche en Environnement et Développement Social.'],

            ['key' => 'identity_image', 'label' => 'Photo principale', 'type' => 'image', 'group' => 'Identité', 'default' => 'assets/images/creds/siege-creds.jpg'],
            ['key' => 'identity_badge', 'label' => 'Mention du badge sur la photo', 'type' => 'text', 'group' => 'Identité', 'default' => 'Université de Kinshasa'],
            ['key' => 'identity_eyebrow', 'label' => 'Étiquette au-dessus du nom', 'type' => 'text', 'group' => 'Identité', 'default' => 'Dénomination officielle'],
            ['key' => 'intro', 'label' => 'Texte de présentation', 'type' => 'textarea', 'group' => 'Identité', 'default' => 'Le CREDS est un centre de recherche interdisciplinaire ancré à l’Université de Kinshasa (UNIKIN). Il produit des connaissances, forme les talents, accompagne l’action publique et promeut des solutions durables en environnement et développement social.'],
            ['key' => 'download_label', 'label' => 'Bouton de téléchargement', 'type' => 'text', 'group' => 'Identité', 'default' => 'Télécharger la présentation institutionnelle'],
            ['key' => 'governance_label', 'label' => 'Bouton gouvernance', 'type' => 'text', 'group' => 'Identité', 'default' => 'Découvrir notre gouvernance'],

            ['key' => 'band_eyebrow', 'label' => 'Étiquette de la bande', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Programme d’action 2026–2030'],
            ['key' => 'band_title', 'label' => 'Titre de la bande', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Vision et mission'],
            ['key' => 'vision_label', 'label' => 'Étiquette de la vision', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Vision 2026–2030'],
            ['key' => 'vision_text', 'label' => 'Texte de la vision', 'type' => 'textarea', 'group' => 'Vision et mission', 'default' => 'Devenir un centre de référence national et international en recherche interdisciplinaire sur l’environnement, le développement social et la durabilité.'],
            ['key' => 'vision_link', 'label' => 'Lien vers la vision', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Lire la vision →'],
            ['key' => 'mission_label', 'label' => 'Étiquette de la mission', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Mission'],
            ['key' => 'mission_text', 'label' => 'Texte de la mission', 'type' => 'textarea', 'group' => 'Vision et mission', 'default' => 'Produire des connaissances, former, accompagner les politiques publiques et promouvoir des solutions durables au bénéfice des communautés.'],
            ['key' => 'mission_link', 'label' => 'Lien vers la mission', 'type' => 'text', 'group' => 'Vision et mission', 'default' => 'Lire la mission →'],

            ['key' => 'context_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Historique et contexte', 'default' => 'assets/images/creds/equipe-unikin.jpg'],
            ['key' => 'context_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Historique et contexte', 'default' => 'Pertinence pour la RDC'],
            ['key' => 'context_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Historique et contexte', 'default' => 'Historique et contexte de création'],
            ['key' => 'context_text', 'label' => 'Texte (date et actes officiels à compléter)', 'type' => 'textarea', 'group' => 'Historique et contexte', 'default' => 'Le CREDS répond aux défis environnementaux et sociaux de la République démocratique du Congo par une approche interdisciplinaire associant environnement, société, économie et culture, avec la prise en compte des savoirs locaux et le renforcement des capacités.'],
            ['key' => 'context_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Historique et contexte', 'default' => 'Découvrir l’historique du CREDS'],

            ['key' => 'values_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Valeurs', 'default' => 'Valeurs'],
            ['key' => 'values_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Valeurs', 'default' => 'Nos valeurs'],
            [
                'key' => 'values', 'label' => 'Valeurs', 'type' => 'repeater', 'group' => 'Valeurs',
                'items' => [['key' => 'name', 'label' => 'Valeur', 'type' => 'text'], ['key' => 'text', 'label' => 'Description', 'type' => 'text']],
                'default' => [
                    ['name' => 'Excellence', 'text' => 'Rayonnement scientifique national et international.'],
                    ['name' => 'Intégrité', 'text' => 'Des informations vérifiables et des données scientifiques fiables.'],
                    ['name' => 'Interdisciplinarité', 'text' => 'Environnement, social, économie, culture et communautés.'],
                    ['name' => 'Inclusion', 'text' => 'Prise en compte des savoirs locaux et des communautés.'],
                    ['name' => 'Innovation', 'text' => 'Promouvoir des solutions durables.'],
                    ['name' => 'Responsabilité sociale', 'text' => 'Une recherche orientée vers le service à la communauté.'],
                ],
            ],

            ['key' => 'more_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Aller plus loin'],
            ['key' => 'more_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Chercheurs, projets, publications, formations et partenaires du CREDS.'],
        ],
    ],

    'equipe' => [
        'title' => 'Équipe',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Équipe'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Les responsables, membres et personnels qui font vivre le CREDS.'],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Gouvernance et équipes'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Rendre la gouvernance du CREDS immédiatement compréhensible'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'La Direction du CREDS constitue le niveau central de pilotage. Le Conseil scientifique et le Comité scientifique lui sont rattachés, avec des fonctions distinctes : orientation et évaluation pour le premier, coordination et programmation pour le second.'],

            ['key' => 'empty_text', 'label' => 'Message si aucun membre', 'type' => 'text', 'group' => 'Groupes', 'default' => 'Les membres seront publiés après validation institutionnelle.'],

            ['key' => 'cta_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Une question sur l’organisation du CREDS ?'],
            ['key' => 'cta_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Consultez l’organisation administrative ou contactez le secrétariat.'],
            ['key' => 'cta_button', 'label' => 'Bouton contact', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Contacter le secrétariat'],
            ['key' => 'cta_button_two', 'label' => 'Bouton gouvernance', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Organisation administrative'],
        ],
    ],

    'gouvernance' => [
        'title' => 'Gouvernance',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Gouvernance'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Une gouvernance scientifique visible : une hiérarchie et des responsabilités clairement identifiées.'],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Une gouvernance scientifique visible'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => 'La Direction du CREDS, point d’ancrage de toute la gouvernance'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'La Direction du CREDS constitue le niveau central. Le Conseil scientifique et le Comité scientifique lui sont rattachés. Le Directeur des programmes et le Secrétariat permanent lui sont directement rattachés. Les huit unités constituent les structures opérationnelles spécialisées rattachées à la Direction.'],
            ['key' => 'intro_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Introduction', 'default' => 'assets/images/creds/siege-creds.jpg'],

            ['key' => 'org_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Organigramme', 'default' => 'Organigramme fonctionnel'],
            ['key' => 'org_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Organigramme', 'default' => 'Organigramme du CREDS'],
            ['key' => 'org_image', 'label' => 'Image de l’organigramme (PNG)', 'type' => 'image', 'group' => 'Organigramme', 'default' => 'assets/images/creds/organigramme-creds.png'],
            ['key' => 'org_caption', 'label' => 'Légende', 'type' => 'textarea', 'group' => 'Organigramme', 'default' => 'Organigramme proposé de la gouvernance scientifique et opérationnelle du CREDS (version de travail à valider par l’UNIKIN/SGR).'],
            ['key' => 'download_label', 'label' => 'Bouton de téléchargement', 'type' => 'text', 'group' => 'Organigramme', 'default' => 'Télécharger l’organigramme'],
            ['key' => 'org_note_title', 'label' => 'Titre de l’avis', 'type' => 'text', 'group' => 'Organigramme', 'default' => 'À valider institutionnellement'],
            ['key' => 'org_note', 'label' => 'Texte de l’avis', 'type' => 'textarea', 'group' => 'Organigramme', 'default' => 'Ce schéma est une proposition de fonctionnement. Les intitulés, rapports hiérarchiques, mandats et pouvoirs doivent être conformes aux actes constitutifs et aux règles de l’Université de Kinshasa.'],

            ['key' => 'direction_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Direction', 'default' => 'Le niveau central'],
            ['key' => 'direction_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Direction', 'default' => 'Direction du CREDS'],
            [
                'key' => 'direction', 'label' => 'Composantes de la Direction', 'type' => 'repeater', 'group' => 'Direction',
                'items' => [
                    ['key' => 'name', 'label' => 'Intitulé', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Texte', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Directeur du Centre', 'text' => 'Représentation du CREDS, pilotage stratégique, coordination générale et responsabilité institutionnelle.'],
                    ['name' => 'Directeur des programmes', 'text' => 'Coordination scientifique et opérationnelle des huit programmes scientifiques.'],
                    ['name' => 'Secrétariat permanent', 'text' => 'Appui administratif et technique, coordination interne, documentation, organisation des réunions et circulation de l’information.'],
                ],
            ],

            ['key' => 'organs_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Conseil et Comité', 'default' => 'Instances rattachées à la Direction'],
            ['key' => 'organs_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Conseil et Comité', 'default' => 'Conseil scientifique ou Comité scientifique ?'],
            ['key' => 'organs_intro', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Conseil et Comité', 'default' => 'Deux organes distincts, aux fonctions complémentaires : orientation et évaluation stratégique d’un côté, coordination et programmation opérationnelle de l’autre.'],
            [
                'key' => 'organs', 'label' => 'Organes', 'type' => 'repeater', 'group' => 'Conseil et Comité',
                'items' => [
                    ['key' => 'name', 'label' => 'Nom', 'type' => 'text', 'required' => true],
                    ['key' => 'role', 'label' => 'Fonction (sous-titre)', 'type' => 'text'],
                    ['key' => 'text', 'label' => 'Description', 'type' => 'textarea'],
                    ['key' => 'items', 'label' => 'Attributions (une par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    [
                        'name' => 'Conseil scientifique',
                        'role' => 'Orientation et conseil',
                        'text' => 'Organe rattaché à la Direction pour l’orientation, le conseil et l’évaluation scientifique stratégique. Il ne se substitue ni à la Direction ni à la coordination quotidienne des programmes.',
                        'items' => "Donne les orientations scientifiques\nÉvalue la qualité et le rayonnement\nConseille la Direction\nExamine les grands projets et partenariats\nAppuie l’ouverture internationale",
                    ],
                    [
                        'name' => 'Comité scientifique',
                        'role' => 'Coordination et programmation',
                        'text' => 'Organe rattaché à la Direction pour la coordination scientifique et la programmation des activités de recherche. Il ne se substitue pas au Conseil scientifique pour l’orientation stratégique ni aux unités spécialisées pour leurs fonctions propres.',
                        'items' => "Coordonne les programmes scientifiques\nExamine les projets de recherche\nSuit l’avancement des activités\nVeille à la qualité méthodologique\nPrépare les activités scientifiques\nMet en œuvre les recommandations du Conseil scientifique",
                    ],
                ],
            ],

            ['key' => 'units_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Unités', 'default' => 'Structures opérationnelles'],
            ['key' => 'units_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Unités', 'default' => 'Huit unités rattachées à la Direction'],
            ['key' => 'units_intro', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Unités', 'default' => 'Trois unités structurantes et cinq unités transversales d’appui scientifique et institutionnel. Ouvrez chaque fiche pour découvrir ses responsabilités.'],
            ['key' => 'core_label', 'label' => 'Intitulé du premier groupe', 'type' => 'text', 'group' => 'Unités', 'default' => 'Les trois unités structurantes'],
            [
                'key' => 'core_units', 'label' => 'Unités structurantes', 'type' => 'repeater', 'group' => 'Unités',
                'items' => [
                    ['key' => 'name', 'label' => 'Unité', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Mandat', 'type' => 'textarea'],
                    ['key' => 'items', 'label' => 'Responsabilités (une par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Unité des sciences naturelles de l’environnement', 'text' => 'Appui aux recherches portant notamment sur l’écologie, la biodiversité, les écosystèmes, les changements climatiques et les ressources naturelles.', 'items' => "Écologie, biodiversité\nChangements climatiques\nRessources naturelles\nSystèmes et écosystèmes\nAppui aux recherches du domaine naturel"],
                    ['name' => 'Unité des sciences sociales de l’environnement', 'text' => 'Appui aux recherches portant notamment sur le développement social et territorial, la justice environnementale, la gouvernance, le genre et les dynamiques communautaires.', 'items' => "Développement social\nJustice environnementale\nGenre et inclusion\nDynamiques communautaires\nPolitiques publiques\nAppui aux recherches du domaine social"],
                    ['name' => 'Unité d’administration et des finances', 'text' => 'Gestion administrative et financière, budget, comptabilité, ressources, marchés, logistique et appui opérationnel.', 'items' => "Gestion administrative\nPlanification et budget\nComptabilité et finances\nPassation des marchés\nLogistique et patrimoine\nRessources humaines\nAppui opérationnel"],
                ],
            ],
            ['key' => 'cross_label', 'label' => 'Intitulé du second groupe', 'type' => 'text', 'group' => 'Unités', 'default' => 'Les cinq unités transversales'],
            [
                'key' => 'cross_units', 'label' => 'Unités transversales', 'type' => 'repeater', 'group' => 'Unités',
                'items' => [
                    ['key' => 'name', 'label' => 'Unité', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Mandat', 'type' => 'textarea'],
                    ['key' => 'items', 'label' => 'Responsabilités (une par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Unité d’éthique et d’intégrité scientifique', 'text' => 'Appui à l’éthique de la recherche, à l’intégrité scientifique, à la conduite responsable de la recherche et au traitement des préoccupations scientifiques, conformément aux règles applicables.', 'items' => "Examen des protocoles\nRespect de l’éthique\nIntégrité scientifique\nProtection des participants\nGestion des cas de manquements"],
                    ['name' => 'Unité éditoriale', 'text' => 'Gestion et valorisation des publications, revue scientifique, actes, ouvrages, working papers et politique éditoriale.', 'items' => "Gestion des publications\nPilotage de la revue scientifique\nQualité éditoriale\nValidation des working papers et actes\nPromotion de la diffusion scientifique"],
                    ['name' => 'Unité de suivi-évaluation scientifique', 'text' => 'Indicateurs, suivi des résultats, qualité, évaluation des activités et préparation du rapport scientifique annuel.', 'items' => "Suivi des indicateurs\nÉvaluation des résultats\nPropositions d’ajustements\nPréparation du rapport scientifique annuel"],
                    ['name' => 'Unité partenariats et mobilisation des ressources', 'text' => 'Développement des partenariats, conventions, réseaux, identification des financements et appui à la mobilisation des ressources.', 'items' => "Développement des partenariats\nIdentification des financements\nSuivi des conventions\nAppui à la mobilisation des ressources\nValorisation des résultats"],
                    ['name' => 'Unité de communication et valorisation scientifique', 'text' => 'Communication institutionnelle et scientifique, site web, médias, diffusion des connaissances, visibilité et valorisation des résultats.', 'items' => "Communication externe et interne\nGestion du site web et des médias\nValorisation des résultats\nDiffusion des connaissances\nÉvénements scientifiques\nAppui à la visibilité du CREDS"],
                ],
            ],

            ['key' => 'programmes_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Articulation avec les programmes'],
            ['key' => 'programmes_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Huit programmes scientifiques, coordonnés par le Directeur des programmes'],
            ['key' => 'programmes_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Programmes', 'default' => 'Les huit programmes scientifiques relèvent de la coordination du Directeur des programmes et sont mis en œuvre par des équipes interdisciplinaires. Le Comité scientifique assure leur coordination scientifique et leur cohérence d’ensemble.'],
            ['key' => 'programmes_button', 'label' => 'Bouton programmes', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Découvrir nos programmes scientifiques'],
            ['key' => 'members_button', 'label' => 'Bouton membres', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Voir les membres / responsables'],
        ],
    ],

    'ancrage-unikin' => [
        'title' => 'Ancrage UNIKIN',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Ancrage UNIKIN'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Un centre de recherche rattaché à l’Université de Kinshasa.'],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Ancrage à l’Université de Kinshasa'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Le CREDS est rattaché à l’Université de Kinshasa'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Introduction', 'default' => 'Le Centre de recherche en environnement et développement social (CREDS) est rattaché à l’Université de Kinshasa. Son cadre institutionnel de rattachement est constitué de l’Université de Kinshasa et des structures de tutelle compétentes, selon les textes applicables.'],
            ['key' => 'intro_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Introduction', 'default' => 'assets/images/creds/equipe-unikin.jpg'],
            ['key' => 'badge', 'label' => 'Pastille sur la photo', 'type' => 'text', 'group' => 'Introduction', 'default' => 'Université de Kinshasa'],

            ['key' => 'pillars_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Cadre institutionnel', 'default' => 'Cadre institutionnel'],
            ['key' => 'pillars_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Cadre institutionnel', 'default' => 'Ce que signifie notre ancrage'],
            [
                'key' => 'pillars', 'label' => 'Cartes', 'type' => 'repeater', 'group' => 'Cadre institutionnel',
                'items' => [
                    ['key' => 'name', 'label' => 'Titre', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Texte', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Rattachement', 'text' => 'Le CREDS est rattaché à l’Université de Kinshasa, avec les structures de tutelle compétentes selon les textes applicables.'],
                    ['name' => 'Siège', 'text' => 'Local n°13, Home 8, Plateau des étudiants, Université de Kinshasa, Commune de Lemba, Kinshasa, RDC.'],
                    ['name' => 'Cadre réglementaire', 'text' => 'Les structures et procédures du CREDS sont alignées sur les textes et procédures de l’Université de Kinshasa et du Secrétariat Général à la Recherche (SGR).'],
                ],
            ],

            ['key' => 'sgr_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'SGR', 'default' => 'Secrétariat Général à la Recherche'],
            ['key' => 'sgr_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'SGR', 'default' => 'Un programme d’action 2026–2030 transmis au SGR'],
            ['key' => 'sgr_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'SGR', 'default' => 'Le contenu institutionnel du CREDS est synthétisé à partir du document transmis au Secrétariat Général à la Recherche de l’Université de Kinshasa. Il présente notamment les objectifs du Centre, sa pertinence pour la RDC et son programme d’action 2026–2030.'],
            ['key' => 'sgr_note', 'label' => 'Avis de validation', 'type' => 'textarea', 'group' => 'SGR', 'default' => 'L’architecture de gouvernance du CREDS est proposée à validation par l’UNIKIN / SGR. Les intitulés, rapports hiérarchiques, mandats et pouvoirs doivent être conformes aux actes constitutifs et aux règles de l’Université de Kinshasa.'],

            ['key' => 'contact_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Coordonnées', 'default' => 'Nous trouver'],
            ['key' => 'contact_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Coordonnées', 'default' => 'Coordonnées officielles'],
            ['key' => 'address', 'label' => 'Adresse', 'type' => 'textarea', 'group' => 'Coordonnées', 'default' => 'Local n°13, Home 8, Plateau des étudiants, Université de Kinshasa, Commune de Lemba, Kinshasa, RDC'],
            ['key' => 'email', 'label' => 'E-mail', 'type' => 'text', 'group' => 'Coordonnées', 'default' => 'info@creds.cd'],
            ['key' => 'phones', 'label' => 'Téléphones (un par ligne)', 'type' => 'textarea', 'group' => 'Coordonnées', 'default' => "+243822227222\n+243979727478"],

            ['key' => 'cta_title', 'label' => 'Titre de l’appel à l’action', 'type' => 'text', 'group' => 'Boutons', 'default' => 'Découvrir notre gouvernance'],
            ['key' => 'cta_text', 'label' => 'Texte de l’appel à l’action', 'type' => 'textarea', 'group' => 'Boutons', 'default' => 'Direction, Conseil scientifique, Comité scientifique, huit unités et huit programmes : une gouvernance scientifique visible.'],
            ['key' => 'governance_button', 'label' => 'Bouton gouvernance', 'type' => 'text', 'group' => 'Boutons', 'default' => 'Découvrir notre gouvernance'],
            ['key' => 'contact_button', 'label' => 'Bouton contact', 'type' => 'text', 'group' => 'Boutons', 'default' => 'Nous contacter'],
        ],
    ],

    ...(require __DIR__.'/partner_pages.php'),
    ...(require __DIR__.'/event_pages.php'),
    ...(require __DIR__.'/media_pages.php'),
    ...(require __DIR__.'/resource_pages.php'),
    ...(require __DIR__.'/publication_pages.php'),
    ...(require __DIR__.'/opportunity_pages.php'),
    ...(require __DIR__.'/research_pages.php'),
    ...(require __DIR__.'/training_pages.php'),
    ...(require __DIR__.'/entry_pages.php'),
    ...(require __DIR__.'/institutional_pages.php'),

    'vision' => [
        'title' => 'Vision',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Vision'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Le positionnement du CREDS : un centre de référence en recherche interdisciplinaire.'],

            ['key' => 'vision_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Vision', 'default' => 'assets/images/creds/equipe-unikin.jpg'],
            ['key' => 'vision_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Vision', 'default' => 'Vision 2026–2030'],
            ['key' => 'vision_statement', 'label' => 'Énoncé de la vision', 'type' => 'textarea', 'group' => 'Vision', 'default' => 'Un centre de référence national et international en recherche interdisciplinaire sur l’environnement, le développement social et la durabilité.'],
            ['key' => 'vision_text', 'label' => 'Texte complémentaire', 'type' => 'textarea', 'group' => 'Vision', 'default' => 'Rattaché à l’Université de Kinshasa, le CREDS inscrit cette vision dans son programme d’action 2026–2030.'],
            ['key' => 'strategy_button', 'label' => 'Bouton stratégie', 'type' => 'text', 'group' => 'Vision', 'default' => 'Lire la stratégie 2026–2030'],

            ['key' => 'axes_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Axes du programme d’action', 'default' => 'Programme d’action 2026–2030'],
            ['key' => 'axes_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Axes du programme d’action', 'default' => 'Cinq axes stratégiques'],
            [
                'key' => 'axes', 'label' => 'Axes', 'type' => 'repeater', 'group' => 'Axes du programme d’action',
                'items' => [['key' => 'name', 'label' => 'Axe', 'type' => 'text', 'required' => true]],
                'default' => [
                    ['name' => 'Recherche scientifique et innovation'],
                    ['name' => 'Formation et renforcement des capacités'],
                    ['name' => 'Service à la communauté et expertise'],
                    ['name' => 'Gouvernance institutionnelle et partenariats'],
                    ['name' => 'Valorisation scientifique et mobilisation des ressources'],
                ],
            ],

            ['key' => 'programmes_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Programmes scientifiques', 'default' => 'Portefeuille scientifique'],
            ['key' => 'programmes_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Programmes scientifiques', 'default' => 'Huit programmes scientifiques'],
            [
                'key' => 'programmes', 'label' => 'Programmes', 'type' => 'repeater', 'group' => 'Programmes scientifiques',
                'items' => [['key' => 'name', 'label' => 'Programme', 'type' => 'text', 'required' => true]],
                'default' => [
                    ['name' => 'Gouvernance environnementale et développement territorial'],
                    ['name' => 'Environnement urbain et gestion durable des déchets'],
                    ['name' => 'Pollution, santé environnementale et qualité de vie'],
                    ['name' => 'Participation citoyenne et cohésion sociale'],
                    ['name' => 'Gestion sociale des projets et sauvegardes environnementales'],
                    ['name' => 'Changements climatiques et résilience urbaine'],
                    ['name' => 'Savoirs endogènes et innovation sociale'],
                    ['name' => 'Éducation environnementale et changement comportemental'],
                ],
            ],
            ['key' => 'programmes_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Programmes scientifiques', 'default' => 'Explorer un programme'],

            ['key' => 'next_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Poursuivre la lecture'],
            ['key' => 'next_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Découvrez la mission et les objectifs qui donnent corps à cette vision.'],
            ['key' => 'next_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Découvrir la mission'],
        ],
    ],

    'mission' => [
        'title' => 'Mission',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Mission'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Mission et objectifs du CREDS : connaître, former, accompagner.'],

            ['key' => 'mission_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Mission', 'default' => 'assets/images/creds/cafe-methodologique.jpg'],
            ['key' => 'mission_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Mission', 'default' => 'Notre mission'],
            ['key' => 'mission_statement', 'label' => 'Énoncé de la mission', 'type' => 'textarea', 'group' => 'Mission', 'default' => 'Produire des connaissances, former, accompagner les politiques publiques et promouvoir des solutions durables.'],
            ['key' => 'mission_text', 'label' => 'Texte complémentaire', 'type' => 'textarea', 'group' => 'Mission', 'default' => 'La mission du CREDS associe production de connaissances, formation, accompagnement des politiques publiques et promotion de solutions durables conciliant environnement, justice sociale et développement économique.'],
            ['key' => 'strategy_button', 'label' => 'Bouton stratégie', 'type' => 'text', 'group' => 'Mission', 'default' => 'Lire la stratégie 2026–2030'],

            ['key' => 'pillars_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Piliers de la mission', 'default' => 'Ce que nous faisons'],
            ['key' => 'pillars_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Piliers de la mission', 'default' => 'Quatre piliers'],
            [
                'key' => 'pillars', 'label' => 'Piliers', 'type' => 'repeater', 'group' => 'Piliers de la mission',
                'items' => [['key' => 'name', 'label' => 'Pilier', 'type' => 'text', 'required' => true]],
                'default' => [
                    ['name' => 'Produire des connaissances'],
                    ['name' => 'Former'],
                    ['name' => 'Accompagner les politiques publiques'],
                    ['name' => 'Promouvoir des solutions durables'],
                ],
            ],

            ['key' => 'objectives_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Objectifs', 'default' => 'Objectifs'],
            ['key' => 'objectives_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Objectifs', 'default' => 'Recherche, formation et service à la communauté'],
            [
                'key' => 'objectives', 'label' => 'Familles d’objectifs', 'type' => 'repeater', 'group' => 'Objectifs',
                'items' => [
                    ['key' => 'name', 'label' => 'Titre', 'type' => 'text', 'required' => true],
                    ['key' => 'items', 'label' => 'Éléments (un par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Objectifs liés à la recherche', 'items' => "Étudier l’impact des activités humaines sur l’environnement et identifier des stratégies de développement durable.\nAnalyser les liens entre justice sociale et gestion environnementale pour promouvoir l’équité et la résilience des communautés.\nDévelopper des modèles de cohabitation harmonieuse entre l’homme et la nature, en tenant compte des aspects socio-économiques et culturels.\nPromouvoir des solutions durables pour la protection de l’environnement et favoriser la recherche interdisciplinaire en sciences de l’environnement.\nMener des recherches avancées en écologie, contribuer à la conservation de la biodiversité et soutenir des pratiques de développement durable à travers des collaborations internationales.\nÉtudier la biodiversité et le fonctionnement des écosystèmes, contribuer à leur préservation et à leur restauration, et sensibiliser à l’importance de la diversité biologique pour le bien-être humain.\nFavoriser l’innovation dans les domaines de l’énergie propre, de la gestion des ressources naturelles et de la réduction des émissions de gaz à effet de serre, tout en renforçant la collaboration entre chercheurs et industriels.\nSuivre et analyser les changements climatiques, étudier les phénomènes naturels et leurs impacts sur l’environnement, et contribuer à l’élaboration de politiques environnementales fondées sur des données scientifiques.\nPromouvoir la recherche sur la durabilité, encourager l’adoption de pratiques respectueuses de l’environnement dans différents secteurs et développer des approches innovantes pour la gestion des déchets.\nCréer des solutions innovantes pour les défis environnementaux, intégrer les principes du développement durable dans la recherche et la formation, et encourager la collaboration entre les secteurs public, privé et associatif.\nAnalyser les impacts du changement climatique sur l’environnement, développer des modèles climatiques pour prévoir les tendances futures, et proposer des solutions d’adaptation et d’atténuation.\nPromouvoir la reconnaissance et la valorisation des droits, des connaissances et des pratiques environnementales des peuples autochtones dans les politiques de développement durable, en collaboration avec les communautés autochtones pour documenter et intégrer leurs savoirs traditionnels dans la gestion des ressources naturelles et la protection de la biodiversité.\nDévelopper des programmes de recherche-action participative pour identifier, documenter et valoriser les savoirs endogènes en matière de gestion de l’environnement et de développement social : pratiques agricoles traditionnelles, systèmes de gestion de l’eau, médecines traditionnelles, intégrés de manière respectueuse et équitable dans les stratégies de développement durable.\nDévelopper une synergie entre les sciences de l’environnement."],
                    ['name' => 'Objectifs liés à la formation', 'items' => "Offrir des programmes éducatifs interdisciplinaires axés sur l’environnement et le développement social, destinés aux étudiants, aux professionnels, aux décideurs et aux tiers intéressés.\nOrganiser des ateliers, séminaires et conférences pour diffuser les connaissances et les innovations en matière d’environnement, de développement social, de développement durable et de justice sociale."],
                    ['name' => 'Objectifs liés au service à la communauté', 'items' => "Encourager la recherche-action participative en impliquant les étudiants, les professionnels, les décideurs, les tiers intéressés et les communautés locales dans des projets de terrain.\nCollaborer avec les acteurs locaux, régionaux et internationaux pour mettre en œuvre des projets de développement durable et de renforcement de la cohésion sociale.\nFournir une expertise et des conseils aux organisations gouvernementales, non gouvernementales et aux entreprises sur les questions environnementales et sociales, notamment dans le processus d’obtention du certificat carbone.\nSensibiliser le public aux enjeux du développement durable et promouvoir des pratiques écologiques et inclusives au sein de la communauté.\nContribuer à l’élaboration de politiques publiques en fournissant des données et des analyses fondées sur la recherche pour soutenir la prise de décision en matière d’environnement et de développement social."],
                ],
            ],

            ['key' => 'next_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Poursuivre la lecture'],
            ['key' => 'next_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Retrouvez la vision 2026–2030 et l’historique du CREDS.'],
            ['key' => 'next_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Lire la vision'],
        ],
    ],

    'historique' => [
        'title' => 'Historique',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Le CREDS'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Historique'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Historique et contexte de création du CREDS.'],

            ['key' => 'intro_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Origines', 'default' => 'assets/images/creds/siege-creds.jpg'],
            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Origines', 'default' => 'Origines'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Origines', 'default' => 'Un centre ancré à l’Université de Kinshasa'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Origines', 'default' => 'Le CREDS est rattaché à l’Université de Kinshasa et dispose d’un siège au Local n°13, Home 8, Plateau des étudiants, Université de Kinshasa, Commune de Lemba, Kinshasa, RDC.'],

            ['key' => 'timeline_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Chronologie', 'default' => 'Repères'],
            ['key' => 'timeline_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Chronologie', 'default' => 'Les grandes étapes'],
            [
                'key' => 'timeline', 'label' => 'Étapes (à compléter avec les dates et actes officiels)', 'type' => 'repeater', 'group' => 'Chronologie',
                'items' => [
                    ['key' => 'date', 'label' => 'Date', 'type' => 'text', 'required' => true],
                    ['key' => 'name', 'label' => 'Titre', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Description', 'type' => 'textarea'],
                ],
                'default' => [
                    ['date' => 'Date à compléter', 'name' => 'Création du CREDS', 'text' => 'La date et les actes officiels de création seront publiés dès qu’ils sont disponibles.'],
                    ['date' => '2026', 'name' => 'Programme d’action 2026–2030', 'text' => 'Définition de la vision, de la mission et de cinq axes stratégiques.'],
                    ['date' => '2026–2030', 'name' => 'Vers un centre de référence', 'text' => 'Ambition : devenir un centre de référence national et international en recherche interdisciplinaire sur l’environnement, le développement social et la durabilité.'],
                ],
            ],

            ['key' => 'context_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Contexte', 'default' => 'Pertinence pour la RDC'],
            ['key' => 'context_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Contexte', 'default' => 'Pourquoi le CREDS ?'],
            [
                'key' => 'context_items', 'label' => 'Éléments de contexte', 'type' => 'repeater', 'group' => 'Contexte',
                'items' => [['key' => 'text', 'label' => 'Élément', 'type' => 'text', 'required' => true]],
                'default' => [
                    ['text' => 'Réponse aux défis environnementaux et sociaux de la RDC'],
                    ['text' => 'Approche interdisciplinaire : environnement, social, économie, culture et communautés'],
                    ['text' => 'Valorisation du patrimoine écologique et des données scientifiques'],
                    ['text' => 'Prise en compte des savoirs locaux et des communautés'],
                    ['text' => 'Renforcement des capacités'],
                    ['text' => 'Recherche orientée vers le service à la communauté'],
                    ['text' => 'Rayonnement scientifique national et international'],
                ],
            ],
            ['key' => 'programmes_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Contexte', 'default' => 'Découvrir nos programmes scientifiques'],
            ['key' => 'presentation_button', 'label' => 'Bouton secondaire', 'type' => 'text', 'group' => 'Contexte', 'default' => 'Retour à la présentation'],
        ],
    ],

    'accueil' => [
        'title' => 'Accueil',
        'fields' => [
            ['key' => 'meta_description', 'label' => 'Description pour les moteurs de recherche', 'type' => 'textarea', 'group' => 'Référencement', 'default' => 'Le CREDS, Centre de recherche en environnement et développement social de l’Université de Kinshasa : recherche, formation, expertise et impact au service des communautés.'],

            ['key' => 'hero_image', 'label' => 'Image du bandeau (utilisée s’il n’y a aucun slide actif)', 'type' => 'image', 'group' => 'Bandeau', 'default' => 'assets/images/creds/siege-creds.jpg'],
            ['key' => 'hero_subtitle', 'label' => 'Sur-titre du bandeau', 'type' => 'text', 'group' => 'Bandeau', 'default' => 'Centre de recherche en environnement et développement social — Université de Kinshasa'],
            ['key' => 'hero_title', 'label' => 'Titre du bandeau', 'type' => 'text', 'group' => 'Bandeau', 'default' => 'La recherche au service de l’environnement, du développement social et des communautés'],

            ['key' => 'intro_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Le CREDS en bref'],
            ['key' => 'intro_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Une plateforme scientifique universitaire au service de la RDC'],
            ['key' => 'intro_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Présentation', 'default' => 'Rattaché à l’Université de Kinshasa, le CREDS produit et diffuse des connaissances interdisciplinaires sur l’environnement, le développement social et la durabilité. Il forme les talents, accompagne les politiques publiques et travaille avec les communautés pour des solutions durables.'],
            ['key' => 'slogan', 'label' => 'Slogan', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Produire des connaissances. Former les talents. Accompagner l’action. Transformer les territoires.'],
            ['key' => 'intro_image', 'label' => 'Photo', 'type' => 'image', 'group' => 'Présentation', 'default' => 'assets/images/creds/equipe-unikin.jpg'],
            ['key' => 'intro_badge', 'label' => 'Mention du badge sur la photo', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Programme d’action 2026–2030'],
            ['key' => 'btn_research', 'label' => 'Bouton recherche', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Découvrir la recherche'],
            ['key' => 'btn_trainings', 'label' => 'Bouton formations', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Voir les formations'],
            ['key' => 'btn_publications', 'label' => 'Bouton publications', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Explorer les publications'],
            ['key' => 'btn_collaborate', 'label' => 'Bouton collaboration', 'type' => 'text', 'group' => 'Présentation', 'default' => 'Collaborer avec le CREDS'],

            ['key' => 'stats_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Chiffres clés', 'default' => 'Le CREDS en mouvement'],
            ['key' => 'stats_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Chiffres clés', 'default' => 'CREDS en chiffres'],
            ['key' => 'stats_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Chiffres clés', 'default' => 'Découvrez en un regard les résultats et l’engagement du CREDS.'],
            ['key' => 'stats_note', 'label' => 'Mention sous les chiffres (année de référence, source)', 'type' => 'text', 'group' => 'Chiffres clés', 'default' => 'Données vérifiées — année de référence : 2026.'],

            ['key' => 'programs_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Portefeuille scientifique'],
            ['key' => 'programs_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Huit programmes scientifiques'],
            ['key' => 'programs_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Programmes', 'default' => 'Mis en œuvre par des équipes interdisciplinaires et coordonnés par le Directeur des programmes.'],
            ['key' => 'programs_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Programmes', 'default' => 'Voir les 8 programmes'],

            ['key' => 'projects_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Projets', 'default' => 'Du problème à l’impact'],
            ['key' => 'projects_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Projets', 'default' => 'Projets mis en avant'],
            ['key' => 'projects_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Projets', 'default' => 'Voir tous les projets'],

            ['key' => 'publications_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Publications', 'default' => 'Bibliothèque scientifique'],
            ['key' => 'publications_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Publications', 'default' => 'Dernières publications'],
            ['key' => 'publications_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Publications', 'default' => 'Toutes les publications'],

            ['key' => 'events_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Événements', 'default' => 'Agenda scientifique'],
            ['key' => 'events_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Événements', 'default' => 'Prochains événements'],
            ['key' => 'events_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Événements', 'default' => 'Voir l’agenda'],

            ['key' => 'news_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Actualités', 'default' => 'Une présence scientifique vivante'],
            ['key' => 'news_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Actualités', 'default' => 'Actualités'],
            ['key' => 'news_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Actualités', 'default' => 'Toutes les actualités'],

            ['key' => 'partners_eyebrow', 'label' => 'Étiquette', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Rayonnement national et international'],
            ['key' => 'partners_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Partenaires', 'default' => 'Ils travaillent avec le CREDS'],

            ['key' => 'partnership_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Appel à partenariat', 'default' => 'Collaborer avec le CREDS'],
            ['key' => 'partnership_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Appel à partenariat', 'default' => 'Universités, institutions publiques, ONG, bailleurs ou entreprises : construisons ensemble des projets de recherche, de formation et d’expertise au service des territoires et des communautés.'],
            ['key' => 'partnership_button', 'label' => 'Bouton principal', 'type' => 'text', 'group' => 'Appel à partenariat', 'default' => 'Devenir partenaire'],
            ['key' => 'partnership_button_two', 'label' => 'Bouton secondaire', 'type' => 'text', 'group' => 'Appel à partenariat', 'default' => 'Demander une expertise'],

            ['key' => 'newsletter_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Newsletter', 'default' => 'Restez informé'],
            ['key' => 'newsletter_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Newsletter', 'default' => 'Publications, événements, formations et opportunités du CREDS, directement dans votre boîte mail.'],
            ['key' => 'newsletter_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Newsletter', 'default' => 'S’abonner'],
            ['key' => 'newsletter_success', 'label' => 'Message de confirmation', 'type' => 'text', 'group' => 'Newsletter', 'default' => 'Merci ! Votre abonnement est bien enregistré.'],
            ['key' => 'newsletter_privacy', 'label' => 'Mention de confidentialité', 'type' => 'text', 'group' => 'Newsletter', 'default' => 'Votre adresse sert uniquement à l’envoi de la newsletter. Désabonnement possible à tout moment.'],
        ],
    ],

    'mentions-legales' => [
        'title' => 'Mentions légales',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Informations légales'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Mentions légales'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Informations sur l’éditeur, l’hébergement et les conditions d’utilisation du site du CREDS.'],

            ['key' => 'updated_at', 'label' => 'Date de dernière mise à jour', 'type' => 'text', 'group' => 'Contenu', 'default' => '13 décembre 2026'],
            ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'group' => 'Contenu', 'default' => 'Le présent site est le site officiel du Centre de recherche en environnement et développement social (CREDS) de l’Université de Kinshasa. En y naviguant, vous acceptez les conditions décrites ci-dessous.'],
            [
                'key' => 'sections', 'label' => 'Rubriques', 'type' => 'repeater', 'group' => 'Contenu',
                'items' => [
                    ['key' => 'name', 'label' => 'Titre de la rubrique', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Texte (un paragraphe par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Éditeur du site', 'text' => "Centre de recherche en environnement et développement social (CREDS), centre de recherche rattaché à l’Université de Kinshasa (UNIKIN).\nSiège : Local n°13, Home 8, Plateau des étudiants, Université de Kinshasa, Commune de Lemba, Kinshasa, République démocratique du Congo.\nCourriel : info@creds.cd — Téléphone : +243 822 227 222 / +243 979 727 478."],
                    ['name' => 'Directeur de la publication', 'text' => 'Le Directeur du Centre, en sa qualité de représentant du CREDS. Les contenus sont préparés par l’Unité de communication et valorisation scientifique et validés par la personne ou l’organe responsable avant publication.'],
                    ['name' => 'Hébergement', 'text' => "Nom de l’hébergeur : à compléter.\nAdresse : à compléter.\nSite web : à compléter."],
                    ['name' => 'Conception et réalisation', 'text' => 'Le site a été conçu et développé par Christian Betoko, développeur web.'],
                    ['name' => 'Propriété intellectuelle', 'text' => "L’ensemble des contenus du site (textes, photographies, logos, cartes, graphiques, documents) est la propriété du CREDS ou de ses auteurs et partenaires, sauf mention contraire.\nLes publications scientifiques restent soumises aux droits de leurs auteurs et éditeurs. Toute reproduction, totale ou partielle, est autorisée à des fins non commerciales d’enseignement ou de recherche, à condition de citer la source (« CREDS — Université de Kinshasa ») et l’adresse de la page.\nToute autre utilisation nécessite l’accord écrit préalable du CREDS."],
                    ['name' => 'Logos et marques des partenaires', 'text' => 'Les logos des partenaires ne sont publiés qu’avec leur autorisation, dans le cadre d’une relation institutionnelle vérifiée. Ils restent la propriété de leurs titulaires.'],
                    ['name' => 'Crédits photographiques', 'text' => 'Photographies : CREDS, sauf mention contraire indiquée sous l’image.'],
                    ['name' => 'Exactitude des informations', 'text' => "Le CREDS veille à publier des informations vérifiées et indique, pour les données sensibles (composition des organes, chiffres clés, projets, événements), leur date de mise à jour.\nLe CREDS ne saurait toutefois garantir l’absence d’erreur ou d’omission. Toute inexactitude peut être signalée à l’adresse info@creds.cd ; elle sera corrigée dans les meilleurs délais."],
                    ['name' => 'Liens externes', 'text' => 'Le site peut contenir des liens vers des sites tiers (partenaires, revues, bases de données). Le CREDS n’exerce aucun contrôle sur ces sites et décline toute responsabilité quant à leur contenu.'],
                    ['name' => 'Données personnelles', 'text' => 'Les informations recueillies via les formulaires du site sont traitées conformément à notre politique de confidentialité.'],
                    ['name' => 'Droit applicable', 'text' => 'Les présentes mentions légales sont soumises au droit de la République démocratique du Congo, ainsi qu’aux textes et règlements de l’Université de Kinshasa.'],
                ],
            ],

            ['key' => 'contact_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Une question sur ces informations ?'],
            ['key' => 'contact_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Contactez le secrétariat du CREDS, qui transmettra votre demande au service concerné.'],
            ['key' => 'contact_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Nous contacter'],
        ],
    ],

    'politique-confidentialite' => [
        'title' => 'Politique de confidentialité',
        'fields' => [
            ['key' => 'breadcrumb_label', 'label' => 'Fil d’Ariane (section)', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Informations légales'],
            ['key' => 'title', 'label' => 'Titre de la page', 'type' => 'text', 'group' => 'En-tête', 'default' => 'Politique de confidentialité'],
            ['key' => 'subtitle', 'label' => 'Sous-titre', 'type' => 'textarea', 'group' => 'En-tête', 'default' => 'Comment le CREDS collecte, utilise et protège vos données personnelles.'],

            ['key' => 'updated_at', 'label' => 'Date de dernière mise à jour', 'type' => 'text', 'group' => 'Contenu', 'default' => '13 décembre 2026'],
            ['key' => 'intro', 'label' => 'Introduction', 'type' => 'textarea', 'group' => 'Contenu', 'default' => 'Le CREDS attache une grande importance à la protection des données personnelles, qui fait partie de son socle d’éthique et d’intégrité scientifique. Cette page explique quelles données sont collectées sur ce site, pourquoi, combien de temps elles sont conservées et comment exercer vos droits.'],
            [
                'key' => 'sections', 'label' => 'Rubriques', 'type' => 'repeater', 'group' => 'Contenu',
                'items' => [
                    ['key' => 'name', 'label' => 'Titre de la rubrique', 'type' => 'text', 'required' => true],
                    ['key' => 'text', 'label' => 'Texte (un paragraphe par ligne)', 'type' => 'textarea'],
                ],
                'default' => [
                    ['name' => 'Responsable du traitement', 'text' => "Centre de recherche en environnement et développement social (CREDS), Université de Kinshasa.\nLocal n°13, Home 8, Plateau des étudiants, Commune de Lemba, Kinshasa, RDC — info@creds.cd."],
                    ['name' => 'Données collectées', 'text' => "Nous ne collectons que les données que vous nous transmettez volontairement via les formulaires du site :\n• Contact et demandes de collaboration (expertise, projet, initiative) : nom, e-mail, téléphone, organisation, message.\n• Newsletter : adresse e-mail et, le cas échéant, nom.\n• Inscriptions aux événements et aux formations : nom, e-mail, téléphone, organisation, message.\n• Candidatures aux opportunités (bourses, stages, postes…) : identité, coordonnées, CV et pièces jointes.\n• Demandes d’adhésion : informations d’identité, parcours et documents justificatifs.\n• Commentaires sur les actualités : nom, e-mail et contenu du commentaire."],
                    ['name' => 'Finalités', 'text' => "Vos données sont utilisées uniquement pour :\n• répondre à vos messages et traiter vos demandes ;\n• gérer les inscriptions, candidatures et adhésions ;\n• vous envoyer la newsletter si vous y êtes abonné ;\n• modérer les commentaires publiés sur le site ;\n• assurer la sécurité du site (prévention des abus et des envois automatisés).\nElles ne sont jamais vendues ni utilisées à des fins commerciales."],
                    ['name' => 'Base du traitement', 'text' => 'Le traitement repose sur votre consentement (envoi d’un formulaire, abonnement à la newsletter) et, pour les inscriptions, candidatures et adhésions, sur les démarches que vous engagez auprès du CREDS.'],
                    ['name' => 'Destinataires', 'text' => "Les données sont accessibles uniquement aux personnes habilitées du CREDS chargées de traiter votre demande (secrétariat, responsables de formation, d’événements ou de programmes, jury de sélection).\nElles peuvent être transmises aux organes compétents de l’Université de Kinshasa lorsque la procédure l’exige. Elles ne sont communiquées à aucun autre tiers sans votre accord, sauf obligation légale."],
                    ['name' => 'Durée de conservation', 'text' => "• Messages et demandes de collaboration : 3 ans après le dernier échange.\n• Newsletter : jusqu’à votre désabonnement.\n• Inscriptions aux événements et formations : 3 ans après l’activité.\n• Candidatures : 2 ans après la clôture de l’appel, sauf si vous êtes retenu.\n• Adhésions : pendant la durée de l’adhésion, puis 3 ans."],
                    ['name' => 'Sécurité', 'text' => 'Le CREDS met en œuvre des mesures techniques et organisationnelles adaptées : accès à l’administration réservé aux personnes autorisées et protégé par mot de passe, pièces jointes stockées hors de l’espace public du site, protection des formulaires contre les envois automatisés, sauvegardes régulières.'],
                    ['name' => 'Cookies', 'text' => "Le site utilise uniquement des cookies techniques indispensables à son fonctionnement : cookie de session et cookie de sécurité des formulaires (protection contre la falsification de requêtes). Ils ne servent à aucun suivi publicitaire et sont supprimés à la fin de votre session ou après une courte durée.\nLa fréquentation du site est mesurée de façon anonyme : seul le nombre de pages vues par jour est enregistré, sans cookie, sans adresse IP ni aucune autre donnée permettant de vous identifier."],
                    ['name' => 'Vos droits', 'text' => "Vous pouvez à tout moment demander l’accès à vos données, leur rectification ou leur suppression, ou vous opposer à leur utilisation.\nPour la newsletter, un lien de désabonnement figure dans chaque envoi.\nPour exercer vos droits, écrivez à info@creds.cd en précisant l’objet de votre demande. Une réponse vous sera apportée dans un délai raisonnable."],
                    ['name' => 'Recherche scientifique', 'text' => 'Cette politique concerne les données collectées via le site. Les données recueillies dans le cadre des projets de recherche (enquêtes, entretiens, données de terrain) font l’objet de procédures spécifiques de consentement, d’anonymisation et de protection, conformément aux règles d’éthique de la recherche de l’Université de Kinshasa.'],
                    ['name' => 'Modification de la politique', 'text' => 'Cette politique peut être mise à jour, notamment en cas d’évolution du site ou de la réglementation. La date de dernière mise à jour figure en haut de la page.'],
                ],
            ],

            ['key' => 'contact_title', 'label' => 'Titre', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Exercer vos droits'],
            ['key' => 'contact_text', 'label' => 'Texte', 'type' => 'textarea', 'group' => 'Pied de page', 'default' => 'Pour toute question relative à vos données personnelles, contactez le CREDS.'],
            ['key' => 'contact_button', 'label' => 'Bouton', 'type' => 'text', 'group' => 'Pied de page', 'default' => 'Nous contacter'],
        ],
    ],
];
