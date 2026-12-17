@include('errors.layout', ['code' => 419, 'icon' => 'ri-time-line', 'tone' => 'amber', 'retry' => true,
    'eyebrow' => __('Session expirée'),
    'heading' => __('Votre session a expiré'),
    'message' => __('Pour votre sécurité, la page est restée ouverte trop longtemps. Rechargez-la puis renvoyez votre formulaire.')])
