@include('errors.layout', ['code' => 401, 'icon' => 'ri-user-forbid-line', 'tone' => 'amber',
    'eyebrow' => __('Authentification requise'),
    'heading' => __('Identifiez-vous pour continuer'),
    'message' => __('Cette page nécessite d’être connecté. Veuillez vous identifier puis réessayer.')])
