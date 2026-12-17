@include('errors.layout', ['code' => 404, 'icon' => 'ri-compass-3-line', 'tone' => 'green', 'search' => true,
    'eyebrow' => __('Page introuvable'),
    'heading' => __('Cette page s’est égarée sur le terrain'),
    'message' => __('La page que vous cherchez n’existe pas, a été déplacée ou son adresse contient une erreur. Utilisez la recherche ou l’une des pages ci-dessous pour retrouver votre chemin.')])
