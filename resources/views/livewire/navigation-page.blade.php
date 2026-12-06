<main class="container py-5">
    <nav aria-label="Fil d’Ariane" class="mb-3">
        <a href="{{ route('home') }}">Accueil</a>
        <span aria-hidden="true"> / </span>
        <span>{{ $page['category'] }}</span>
    </nav>

    <h1>{{ $page['title'] }}</h1>
    <p>Le contenu de cette rubrique du CREDS sera bientôt disponible.</p>
</main>
