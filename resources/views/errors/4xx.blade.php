@include('errors.layout', ['code' => $exception->getStatusCode(), 'icon' => 'ri-error-warning-line', 'tone' => 'amber',
    'eyebrow' => __('Requête impossible'),
    'heading' => __('Cette demande n’a pas pu aboutir'),
    'message' => __('La requête envoyée n’a pas pu être traitée. Vérifiez l’adresse ou revenez à l’accueil.')])
