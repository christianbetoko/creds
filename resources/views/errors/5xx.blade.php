@include('errors.layout', ['code' => $exception->getStatusCode(), 'icon' => 'ri-tools-line', 'tone' => 'red', 'retry' => true,
    'eyebrow' => __('Service indisponible'),
    'heading' => __('Le service est momentanément indisponible'),
    'message' => __('Un problème temporaire empêche l’affichage de cette page. Réessayez dans quelques instants.')])
