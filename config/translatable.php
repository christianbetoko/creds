<?php

/*
 | Champs de contenu traduisibles en anglais.
 |
 | Pour chaque table : champ => type de saisie dans Filament (text, textarea, rich, repeater).
 | Chaque champ a une colonne « {champ}_en ». Sur le site public en anglais, la valeur
 | anglaise est affichée si elle est remplie ; sinon le texte français sert de repli.
 | Dans l'administration, les champs gardent toujours leur valeur française.
 */
return [
    'articles' => ['title' => 'text', 'excerpt' => 'textarea', 'content' => 'rich'],
    'article_categories' => ['name' => 'text', 'description' => 'textarea'],
    'document_types' => ['name' => 'text'],
    'entreprises' => ['name' => 'text'],
    'entries' => ['title' => 'text', 'location' => 'text', 'beneficiaries' => 'text', 'person_role' => 'text', 'summary' => 'textarea', 'body' => 'textarea'],
    'entry_types' => ['name' => 'text'],
    'events' => ['title' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'rich', 'program' => 'repeater'],
    'event_types' => ['name' => 'text', 'description' => 'textarea'],
    'faqs' => ['question' => 'text', 'answer' => 'textarea'],
    'faq_categories' => ['name' => 'text'],
    'gallery_albums' => ['title' => 'text', 'description' => 'textarea'],
    'media_items' => ['title' => 'text', 'summary' => 'textarea'],
    'media_types' => ['name' => 'text'],
    'opportunities' => ['title' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'rich', 'eligibility' => 'textarea', 'how_to_apply' => 'textarea'],
    'opportunity_types' => ['name' => 'text'],
    'partners' => ['country' => 'text', 'description' => 'textarea'],
    'partner_categories' => ['name' => 'text', 'description' => 'textarea'],
    'partnership_types' => ['name' => 'text', 'description' => 'textarea'],
    'programs' => ['title' => 'text', 'summary' => 'textarea', 'problematic' => 'textarea', 'objective' => 'textarea', 'themes' => 'textarea', 'results' => 'textarea'],
    'projects' => ['title' => 'text', 'location' => 'text', 'funding' => 'text', 'summary' => 'textarea', 'context' => 'textarea', 'objectives' => 'textarea', 'methodology' => 'textarea', 'results' => 'textarea', 'impact' => 'textarea'],
    'publications' => ['title' => 'text', 'keywords' => 'text', 'abstract' => 'textarea'],
    'publication_types' => ['name' => 'text'],
    'resource_documents' => ['title' => 'text', 'description' => 'textarea'],
    'slides' => ['name' => 'text', 'description' => 'textarea'],
    'social_links' => ['label' => 'text'],
    'stats' => ['title' => 'text'],
    'team_groups' => ['name' => 'text', 'description' => 'textarea'],
    'team_members' => ['role' => 'text', 'grade' => 'text', 'expertise' => 'text', 'qualification' => 'textarea', 'bio' => 'textarea'],
    'trainings' => ['title' => 'text', 'duration' => 'text', 'fee' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'textarea', 'objectives' => 'textarea', 'audience' => 'textarea', 'prerequisites' => 'textarea'],
    'training_types' => ['name' => 'text'],
];
