@include('errors.layout', ['code' => 429, 'icon' => 'ri-hourglass-line', 'tone' => 'amber', 'retry' => true,
    'eyebrow' => __('Trop de requêtes'),
    'heading' => __('Un peu de patience…'),
    'message' => __('Vous avez effectué trop de demandes en peu de temps. Patientez une minute, puis réessayez.')])
