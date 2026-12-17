@include('errors.layout', ['code' => 403, 'icon' => 'ri-lock-2-line', 'tone' => 'amber',
    'eyebrow' => __('Accès refusé'),
    'heading' => __('Cet espace est réservé'),
    'message' => __('Vous n’avez pas l’autorisation d’accéder à cette page. Si vous pensez qu’il s’agit d’une erreur, contactez l’équipe du CREDS.')])
