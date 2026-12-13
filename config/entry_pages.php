<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$t = fn (string $icon, string $name, string $text = '') => ['icon' => $icon, 'name' => $name, 'text' => $text];

$expertise = 'Expertise & Services';
$impact = 'Impact & Communautés';

// slug => [section, titre, intitulé, sous-titre, texte, titre des thèmes, thèmes, form_kind, boutons[[texte, lien]]]
$pages = [
    'etudes' => [$expertise, 'Études', 'Études environnementales et sociales', 'Mettre la science au service de l’action.', 'Études d’impact environnemental et social, plans de réinstallation des populations et plans de gestion environnementale.', 'Nos domaines d’étude', [
        $t('ri-file-search-line', 'Études d’impact environnemental et social'),
        $t('ri-home-heart-line', 'Plans de réinstallation des populations'),
        $t('ri-file-shield-2-line', 'Plans de gestion environnementale'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Devenir partenaire', '/universites#formulaire']]],
    'audits' => [$expertise, 'Audits', 'Audits environnementaux et sociaux', 'Des audits rigoureux fondés sur la recherche.', 'Le CREDS réalise des audits environnementaux et sociaux pour les institutions publiques, les ONG et les entreprises.', 'Notre offre', [
        $t('ri-shield-check-line', 'Audits environnementaux et sociaux'),
        $t('ri-scales-3-line', 'Conseil aux institutions publiques, ONG et entreprises'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Devenir partenaire', '/universites#formulaire']]],
    'evaluation' => [$expertise, 'Évaluation', 'Évaluation', 'Valoriser l’expertise sans confondre activité commerciale et mission scientifique.', 'Évaluation environnementale et sociale des projets, programmes et politiques, appuyée sur les méthodes de recherche du CREDS.', 'Notre offre', [
        $t('ri-bar-chart-box-line', 'Évaluation de projets et programmes'),
        $t('ri-customer-service-2-line', 'Conseil aux institutions publiques, ONG et entreprises'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Devenir partenaire', '/universites#formulaire']]],
    'appui-technique' => [$expertise, 'Appui technique', 'Appui technique', 'Formation professionnelle et accompagnement technique.', 'Le CREDS accompagne les institutions publiques, les ONG et les entreprises par du conseil, de la formation et de l’accompagnement technique.', 'Notre offre', [
        $t('ri-customer-service-2-line', 'Conseil aux institutions publiques, ONG et entreprises'),
        $t('ri-graduation-cap-line', 'Formation professionnelle et accompagnement technique'),
        $t('ri-chat-check-line', 'Mécanismes de gestion des plaintes'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Devenir partenaire', '/universites#formulaire']]],
    'sauvegardes' => [$expertise, 'Sauvegardes', 'Sauvegardes environnementales et sociales', 'Gestion sociale des projets et sauvegardes environnementales.', 'Expertise et recherche sur la gestion sociale des projets et les sauvegardes environnementales, portées par le programme 5 du CREDS.', 'Notre offre', [
        $t('ri-shield-star-line', 'Sauvegardes environnementales et sociales'),
        $t('ri-chat-check-line', 'Mécanismes de gestion des plaintes'),
        $t('ri-home-heart-line', 'Plans de réinstallation des populations'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Voir le programme', '/programmes']]],
    'dechets' => [$expertise, 'Déchets', 'Gestion durable des déchets', 'Environnement urbain et gestion durable des déchets.', 'Recherche et appui à la gestion durable des déchets en milieu urbain, portés par le programme 2 du CREDS.', 'Notre offre', [
        $t('ri-recycle-line', 'Gestion durable des déchets'),
        $t('ri-plant-line', 'Entrepreneuriat vert'),
        $t('ri-community-line', 'Accompagnement d’initiatives locales d’assainissement'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Voir le programme', '/programmes']]],
    'climat' => [$expertise, 'Climat', 'Climat et résilience urbaine', 'Changements climatiques et résilience urbaine.', 'Recherche et expertise sur les changements climatiques et la résilience urbaine, portées par le programme 6 du CREDS.', 'Notre offre', [
        $t('ri-sun-cloudy-line', 'Changements climatiques et résilience urbaine'),
        $t('ri-cloud-line', 'Certification carbone'),
    ], 'expertise', [['Demander une expertise', '#formulaire'], ['Voir le programme', '/programmes']]],

    'recherche-action' => [$impact, 'Recherche-action', 'Recherche-action participative', 'Recherche-action et utilité sociale.', 'Traduire la mission communautaire du CREDS en résultats visibles auprès des communautés.', 'Nos actions', [
        $t('ri-flask-line', 'Recherche-action participative'),
        $t('ri-community-line', 'Accompagnement d’initiatives locales d’assainissement'),
        $t('ri-hand-heart-line', 'Appui aux organisations communautaires'),
        $t('ri-plant-line', 'Entrepreneuriat vert'),
    ], 'initiative', [['Voir nos actions', '#liste'], ['Proposer une initiative', '#formulaire']]],
    'savoirs-endogenes' => [$impact, 'Savoirs endogènes', 'Savoirs endogènes', 'Valoriser les connaissances locales.', 'Le CREDS valorise les savoirs endogènes et les connaissances locales comme sources d’innovation sociale.', 'Nos actions', [
        $t('ri-seedling-line', 'Valorisation des savoirs endogènes et connaissances locales'),
    ], 'initiative', [['Voir nos actions', '#liste'], ['Proposer une initiative', '#formulaire']]],
    'sensibilisation' => [$impact, 'Sensibilisation', 'Sensibilisation environnementale', 'Éducation environnementale et changement comportemental.', 'Des actions de sensibilisation pour changer durablement les comportements.', 'Nos actions', [
        $t('ri-megaphone-line', 'Sensibilisation environnementale'),
        $t('ri-community-line', 'Accompagnement d’initiatives locales'),
    ], 'initiative', [['Voir nos actions', '#liste'], ['Proposer une initiative', '#formulaire']]],
    'politiques-publiques' => [$impact, 'Politiques publiques', 'De la connaissance à la décision', 'Faire apparaître le rôle du CREDS dans le débat public.', 'Notes politiques, recommandations scientifiques et appui aux institutions publiques.', 'Ce que fait le CREDS', [
        $t('ri-file-text-line', 'Notes politiques'),
        $t('ri-lightbulb-flash-line', 'Recommandations scientifiques'),
        $t('ri-chat-poll-line', 'Participation aux consultations nationales'),
        $t('ri-government-line', 'Appui scientifique aux institutions publiques'),
        $t('ri-discuss-line', 'Dialogues science–politique'),
        $t('ri-download-2-line', 'Téléchargement de policy briefs'),
        $t('ri-route-line', 'Traçabilité des résultats ayant nourri une politique', 'Lorsque documentée.'),
    ], null, [['Voir les policy briefs', '/policy-briefs'], ['Voir nos contributions', '#liste']]],
    'histoires-impact' => [$impact, 'Histoires d’impact', 'Mesurer ce que produit le CREDS', 'Une page stratégique pour les partenaires et bailleurs.', 'Témoignages et histoires d’impact : des résultats concrets, vérifiables et documentés.', 'Les cinq dimensions de l’impact', [
        $t('ri-microscope-line', 'Impact scientifique', 'Publications, projets, collaborations.'),
        $t('ri-graduation-cap-line', 'Impact académique', 'Personnes formées, jeunes chercheurs.'),
        $t('ri-group-line', 'Impact communautaire', 'Communautés accompagnées.'),
        $t('ri-hand-coin-line', 'Impact institutionnel', 'Partenariats, expertise.'),
        $t('ri-government-line', 'Impact politique', 'Recommandations et politiques éclairées.'),
    ], 'initiative', [['Voir les résultats', '#liste'], ['Télécharger le rapport annuel', '/rapports-annuels']]],
];

$result = [];

foreach ($pages as $slug => [$section, $title, $heading, $subtitle, $intro, $topicsTitle, $topics, $kind, $buttons]) {
    $expertiseForm = $kind === 'expertise';

    $result[$slug] = [
        'title' => $title,
        'form_kind' => $kind,
        'fields' => [
            $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', $section),
            $f('title', 'Titre de la page', 'text', 'En-tête', $title),
            $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $subtitle),
            $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', $section),
            $f('intro_title', 'Titre', 'text', 'Introduction', $heading),
            $f('intro_text', 'Texte', 'textarea', 'Introduction', $intro),
            $f('topics_title', 'Titre de la liste', 'text', 'Offre / actions', $topicsTitle),
            $f('topics', 'Offre / actions', 'repeater', 'Offre / actions', $topics, ['items' => [
                ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Titre', 'type' => 'text'],
                ['key' => 'text', 'label' => 'Description', 'type' => 'text'],
            ]]),
            $f('list_title', 'Titre des réalisations', 'text', 'Réalisations', $expertiseForm ? 'Nos réalisations' : 'Nos actions et résultats'),
            $f('empty_text', 'Texte si aucune réalisation', 'textarea', 'Réalisations', 'Les réalisations seront publiées prochainement.'),
            $f('btn1_label', 'Bouton 1 — texte', 'text', 'Boutons', $buttons[0][0]),
            $f('btn1_url', 'Bouton 1 — lien', 'text', 'Boutons', $buttons[0][1]),
            $f('btn2_label', 'Bouton 2 — texte', 'text', 'Boutons', $buttons[1][0]),
            $f('btn2_url', 'Bouton 2 — lien', 'text', 'Boutons', $buttons[1][1]),
            $f('form_title', 'Formulaire — titre', 'text', 'Formulaire', $expertiseForm ? 'Demander une expertise' : 'Proposer une initiative'),
            $f('form_text', 'Formulaire — texte', 'textarea', 'Formulaire', $expertiseForm
                ? 'Décrivez votre besoin : l’équipe du CREDS vous répondra pour étudier avec vous la meilleure façon d’y répondre.'
                : 'Vous portez une initiative locale ou souhaitez collaborer avec le CREDS ? Décrivez votre projet, l’équipe vous répondra.'),
        ],
    ];
}

return $result;
