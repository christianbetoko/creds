<main>
    <section class="rs-breadcrumb-area rs-breadcrumb-one">
        <div class="container">
            <nav aria-label="Fil d’Ariane" class="mb-3">
                <a href="{{ route('home') }}">Accueil</a>
                <span aria-hidden="true"> / </span>
                <span>{{ $page['category'] }}</span>
            </nav>
            <h1 class="rs-breadcrumb-title">{{ $page['title'] }}</h1>
            <p class="rs-breadcrumb-desc">
                Découvrez l’identité et les coordonnées de {{ $entreprise?->name ?? 'CREDS' }}.
            </p>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            @if ($entreprise)
                <div class="row align-items-center g-5">
                    <div class="col-lg-5">
                        <div class="p-4 border rounded text-center">
                            @if (filled($entreprise->logo))
                                <img
                                    src="{{ asset('storage/'.$entreprise->logo) }}"
                                    alt="Logo de {{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}"
                                    class="img-fluid"
                                    loading="lazy"
                                >
                            @elseif (filled($entreprise->logo2))
                                <img
                                    src="{{ asset('storage/'.$entreprise->logo2) }}"
                                    alt="Logo de {{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}"
                                    class="img-fluid"
                                    loading="lazy"
                                >
                            @else
                                <span class="h2">{{ $entreprise->sigle ?? 'CREDS' }}</span>
                            @endif
                        </div>

                        @if (filled($entreprise->logo_white) || filled($entreprise->logo2_white))
                            <div class="mt-3 p-4 rounded text-center bg-dark">
                                @if (filled($entreprise->logo_white))
                                    <img
                                        src="{{ asset('storage/'.$entreprise->logo_white) }}"
                                        alt="Logo blanc de {{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}"
                                        class="img-fluid"
                                        loading="lazy"
                                    >
                                @else
                                    <img
                                        src="{{ asset('storage/'.$entreprise->logo2_white) }}"
                                        alt="Logo blanc de {{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}"
                                        class="img-fluid"
                                        loading="lazy"
                                    >
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-7">
                        <span class="text-uppercase">{{ $page['category'] }}</span>
                        <h2>{{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}</h2>

                        @if (filled($entreprise->sigle))
                            <p><strong>Sigle :</strong> {{ $entreprise->sigle }}</p>
                        @endif

                        <p>
                            Le CREDS conduit des activités de recherche, de formation et d’expertise
                            en environnement et développement social.
                        </p>

                        <div class="row g-3 mt-3">
                            @if (filled($entreprise->address))
                                <div class="col-md-6">
                                    <h3 class="h5">Adresse</h3>
                                    <p>{{ $entreprise->address }}</p>
                                </div>
                            @endif

                            @if (filled($entreprise->phone))
                                <div class="col-md-6">
                                    <h3 class="h5">Téléphone</h3>
                                    <p><a href="tel:{{ $entreprise->phone }}">{{ $entreprise->phone }}</a></p>
                                </div>
                            @endif

                            @if (filled($entreprise->email))
                                <div class="col-md-6">
                                    <h3 class="h5">Courriel</h3>
                                    <p><a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a></p>
                                </div>
                            @endif

                            @if (filled($entreprise->latitude) && filled($entreprise->longitude))
                                <div class="col-md-6">
                                    <h3 class="h5">Coordonnées</h3>
                                    <p>{{ $entreprise->latitude }}, {{ $entreprise->longitude }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <p>Les informations de présentation ne sont pas encore renseignées.</p>
            @endif
        </div>
    </section>
</main>
