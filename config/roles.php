<?php

/*
 | Rôles éditoriaux de l'administration (cahier des charges, PAGE 41).
 |
 | 'sections' : rubriques de l'admin accessibles ('*' = toutes).
 | 'publish'  : peut mettre en ligne (cases « Publié / Visible / Actif »). Sinon, les fiches restent
 |              en brouillon jusqu'à validation par un rôle autorisé.
 | 'delete'   : peut supprimer.
 */
return [
    'roles' => [
        'admin' => ['label' => 'Administrateur technique', 'sections' => '*', 'publish' => true, 'delete' => true],
        'editor' => ['label' => 'Administrateur éditorial', 'sections' => ['institutional', 'research', 'publications', 'training', 'communication', 'membership'], 'publish' => true, 'delete' => true],
        'scientific' => ['label' => 'Responsable scientifique / validation', 'sections' => ['institutional', 'research', 'publications'], 'publish' => true, 'delete' => true],
        'publications' => ['label' => 'Responsable publications', 'sections' => ['publications'], 'publish' => true, 'delete' => true],
        'training' => ['label' => 'Responsable formation', 'sections' => ['training'], 'publish' => true, 'delete' => true],
        'communication' => ['label' => 'Responsable communication', 'sections' => ['communication', 'institutional'], 'publish' => true, 'delete' => true],
        'contributor' => ['label' => 'Contributeur des programmes', 'sections' => ['research', 'publications'], 'publish' => false, 'delete' => false],
    ],

    // Modèle => rubrique. Un modèle absent de la liste est réservé à l'administrateur technique.
    'sections' => [
        'StaticPage' => 'institutional', 'TeamMember' => 'institutional', 'TeamGroup' => 'institutional',
        'Partner' => 'institutional', 'PartnerCategory' => 'institutional', 'PartnershipType' => 'institutional',
        'Faq' => 'institutional', 'FaqCategory' => 'institutional',

        'Program' => 'research', 'Project' => 'research', 'Entry' => 'research', 'EntryType' => 'research',
        'CollaborationRequest' => 'research',

        'Publication' => 'publications', 'PublicationType' => 'publications',
        'ResourceDocument' => 'publications', 'DocumentType' => 'publications',

        'Training' => 'training', 'TrainingType' => 'training', 'TrainingRegistration' => 'training',
        'Event' => 'training', 'EventType' => 'training', 'EventRegistration' => 'training',
        'Opportunity' => 'training', 'OpportunityType' => 'training', 'OpportunityApplication' => 'training',

        'Article' => 'communication', 'ArticleCategory' => 'communication', 'ArticleComment' => 'communication',
        'MediaItem' => 'communication', 'MediaType' => 'communication', 'GalleryAlbum' => 'communication',
        'Slide' => 'communication', 'Stat' => 'communication', 'SocialLink' => 'communication',
        'NewsletterCampaign' => 'communication', 'NewsletterSubscriber' => 'communication', 'ContactMessage' => 'communication',

        'MembershipApplication' => 'membership',

        // Réservés à l'administrateur technique : 'Entreprise', 'User', 'ActivityLog'.
    ],

    // Champs considérés comme « mise en ligne ».
    'publish_fields' => ['is_published', 'is_active', 'status'],
];
