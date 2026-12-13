<?php

$f = fn (string $key, string $label, string $type, string $group, $default, array $extra = []) => array_merge(
    ['key' => $key, 'label' => $label, 'type' => $type, 'group' => $group, 'default' => $default],
    $extra,
);

$pages = [
    'articles' => ['Articles', 'Articles scientifiques', 'Les articles scientifiques issus des recherches du CREDS, indexables et téléchargeables.', 'Articles scientifiques'],
    'ouvrages' => ['Ouvrages', 'Ouvrages collectifs', 'Les ouvrages collectifs et monographies publiés par le CREDS et ses chercheurs.', 'Ouvrages collectifs'],
    'revue' => ['Revue', 'Revue scientifique du CREDS', 'Le programme d’action prévoit la création d’une revue scientifique du CREDS : publication et comité éditorial.', 'Revue scientifique du CREDS'],
    'actes' => ['Actes', 'Actes de congrès', 'Les actes des congrès, colloques et événements scientifiques du CREDS.', 'Actes de congrès'],
    'rapports' => ['Rapports', 'Rapports scientifiques et de terrain', 'Les rapports scientifiques et rapports de terrain du CREDS.', 'Rapports scientifiques et de terrain'],
    'working-papers' => ['Working Papers', 'Working Papers', 'Les travaux en cours, soumis à la discussion avant publication.', 'Working Papers'],
    'policy-briefs' => ['Policy Briefs', 'Policy Briefs', 'Les notes politiques du CREDS à destination des décideurs.', 'Policy Briefs / notes politiques'],
];

$result = [];

foreach ($pages as $slug => [$title, $heading, $subtitle, $intro]) {
    $fields = [
        $f('breadcrumb_label', 'Fil d’Ariane (section)', 'text', 'En-tête', 'Publications scientifiques'),
        $f('title', 'Titre de la page', 'text', 'En-tête', $title),
        $f('subtitle', 'Sous-titre', 'textarea', 'En-tête', $subtitle),
        $f('intro_eyebrow', 'Étiquette', 'text', 'Introduction', 'Bibliothèque scientifique du CREDS'),
        $f('intro_title', 'Titre', 'text', 'Introduction', $heading),
        $f('intro_text', 'Texte', 'textarea', 'Introduction', 'Une rubrique majeure et indexable : retrouvez les productions scientifiques du CREDS et recherchez-les par mot-clé, auteur ou année.'),
        $f('search_placeholder', 'Texte de la recherche', 'text', 'Catalogue', 'Rechercher une publication…'),
        $f('filter_all', 'Libellé « toutes »', 'text', 'Catalogue', 'Toutes'),
        $f('empty_text', 'Texte si aucune publication', 'textarea', 'Catalogue', 'Les publications seront mises en ligne prochainement.'),
        $f('cta_title', 'Titre de l’appel à l’action', 'text', 'Appel à l’action', 'Valoriser la production scientifique'),
        $f('cta_text', 'Texte', 'textarea', 'Appel à l’action', 'Chaque publication est liée à un auteur, un programme, une année et des mots-clés pour être visible, traçable et durable.'),
        $f('cta_button', 'Bouton', 'text', 'Appel à l’action', 'Nous contacter'),
    ];

    if ($slug === 'revue') {
        $policy = fn (string $icon, string $name, string $text) => ['icon' => $icon, 'name' => $name, 'text' => $text];

        $fields = array_merge($fields, [
            $f('journal_name', 'Nom officiel de la revue', 'text', 'La revue', 'Nom officiel de la revue — à définir'),
            $f('journal_issn', 'ISSN / eISSN', 'text', 'La revue', 'À renseigner lorsque obtenu'),
            $f('policies', 'Politiques et processus éditoriaux', 'repeater', 'La revue', [
                $policy('ri-team-line', 'Comité éditorial', 'Composition et rôle du comité éditorial.'),
                $policy('ri-survey-line', 'Comité scientifique / reviewers', 'Relecteurs et comité scientifique de la revue.'),
                $policy('ri-file-edit-line', 'Instructions aux auteurs', 'Consignes de soumission et de présentation des articles.'),
                $policy('ri-eye-line', 'Processus de peer review', 'Évaluation par les pairs des manuscrits soumis.'),
                $policy('ri-scales-3-line', 'Éthique éditoriale', 'Principes éthiques de la publication scientifique.'),
                $policy('ri-error-warning-line', 'Conflits d’intérêts', 'Politique de déclaration des conflits d’intérêts.'),
                $policy('ri-edit-box-line', 'Correction / retrait', 'Politique de correction et de retrait des publications.'),
                $policy('ri-lock-unlock-line', 'Open Access, archivage, DOI', 'Selon faisabilité.'),
            ], ['items' => [
                ['key' => 'icon', 'label' => 'Icône (remixicon)', 'type' => 'text'],
                ['key' => 'name', 'label' => 'Titre', 'type' => 'text'],
                ['key' => 'text', 'label' => 'Description', 'type' => 'text'],
            ]]),
            $f('btn_submit', 'Bouton « Soumettre un article »', 'text', 'La revue', 'Soumettre un article'),
            $f('btn_issues', 'Bouton « Consulter les numéros »', 'text', 'La revue', 'Consulter les numéros'),
            $f('submit_title', 'Titre du formulaire de soumission', 'text', 'Soumission', 'Soumettre un article'),
            $f('submit_text', 'Texte du formulaire de soumission', 'textarea', 'Soumission', 'Envoyez votre manuscrit au comité éditorial de la revue. Il sera examiné selon le processus d’évaluation par les pairs décrit ci-dessus ; un accusé de réception vous est adressé par e-mail.'),
        ]);
    }

    $result[$slug] = ['title' => $title, 'fields' => $fields];
}

return $result;
