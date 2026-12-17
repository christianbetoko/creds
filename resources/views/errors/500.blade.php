@include('errors.layout', ['code' => 500, 'icon' => 'ri-tools-line', 'tone' => 'red', 'retry' => true,
    'eyebrow' => __('Erreur du serveur'),
    'heading' => __('Un incident technique est survenu'),
    'message' => __('Le serveur a rencontré un problème inattendu. Notre équipe en est informée. Réessayez dans quelques instants.')])
