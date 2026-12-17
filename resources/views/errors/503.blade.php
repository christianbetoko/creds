@include('errors.layout', ['code' => 503, 'icon' => 'ri-settings-3-line', 'tone' => 'green', 'retry' => true,
    'eyebrow' => __('Maintenance en cours'),
    'heading' => __('Le site fait peau neuve'),
    'message' => __('Le site du CREDS est momentanément indisponible pour une opération de maintenance. Il sera de retour très bientôt, merci de votre patience.')])
