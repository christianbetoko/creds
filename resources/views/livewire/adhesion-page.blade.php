<main class="bg-primary membership-page">
    <style>
        .membership-page {
            --membership-ink: #173c34;
            --membership-green: var(--cx-green-dark);
            --membership-muted: var(--cx-muted);
            color: var(--membership-ink);
        }

        .membership-card {
            border: 1px solid #e0e9e3;
            border-radius: var(--cx-r-sm);
            background: #fff;
            box-shadow: 0 10px 35px rgba(23, 60, 52, .06);
        }

        .membership-card h2 {
            color: var(--membership-green);
        }

        .membership-page .row {
            --bs-gutter-x: 1rem;
        }

        .membership-form-panel,
        .membership-form-panel form,
        .membership-card {
            min-width: 0;
        }

        .membership-form-panel form {
            grid-template-columns: minmax(0, 1fr);
        }

        .membership-fieldset {
            min-width: 0;
            width: 100%;
            padding: 1.25rem;
            border: 1px solid #e0e9e3;
            border-radius: var(--cx-r-sm);
            background: #f8fbf9;
        }

        .membership-card {
            width: 100%;
        }

        .membership-fieldset > legend {
            float: none;
            width: auto;
            margin: 0 0 .75rem;
            padding: 0 .4rem;
            color: var(--membership-green);
            font-size: 1rem;
        }

        .membership-page .form-label,
        .membership-page legend {
            font-weight: 600;
        }

        .membership-page .form-control,
        .membership-page .form-select {
            min-height: 48px;
            border-color: #d7e2db;
        }

        .membership-page textarea.form-control {
            min-height: 120px;
        }

        .membership-page .form-check-input[type="checkbox"],
        .membership-page .form-check-input[type="radio"] {
            display: inline-block;
            float: none;
            width: 1.15rem;
            height: 1.15rem;
            margin: .2rem .55rem 0 0;
            opacity: 1;
            visibility: visible;
        }

        .membership-page .form-check-label {
            color: var(--membership-ink);
            line-height: 1.5;
            cursor: pointer;
        }

        .membership-help {
            color: var(--membership-muted);
        }

        .membership-panel-desc {
            color: rgba(255, 255, 255, .8);
        }

        .membership-form-panel .rs-contact-form-title {
            color: #fff;
        }

        @media (max-width: 991.98px) {
            .membership-form-panel form .row {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) !important;
                gap: 1rem;
                margin: 0;
            }

            .membership-form-panel form .row > [class*="col-"] {
                grid-column: 1 / -1;
                width: 100% !important;
                max-width: 100% !important;
                min-width: 0;
                margin: 0;
                padding-inline: 0;
            }

            .membership-form-panel form .d-flex.flex-wrap {
                align-items: flex-start;
                flex-direction: column;
            }

            .membership-form-panel form .flex-column.flex-sm-row {
                align-items: stretch !important;
                flex-direction: column !important;
            }
        }

        @media (max-width: 575.98px) {
            .membership-page .membership-form-panel {
                padding: 1.5rem 1rem 2rem;
            }

            .membership-page .membership-card {
                padding: 1.25rem;
            }

            .membership-page .membership-fieldset {
                padding: .875rem;
            }

            .membership-page input[type="file"] {
                max-width: 100%;
                min-width: 0;
            }
        }
    </style>

    <section class="rs-breadcrumb-area rs-breadcrumb-one rs-contact-breadcrumb p-relative">
        <div class="container-fluid g-0">
            <div class="row">
                <div class="col-xl-6 col-lg-10">
                    <div class="rs-breadcrumb-wrapper">
                        <div class="rs-breadcrumb-menu">
                            <nav aria-label="{{ __('Fil d’Ariane') }}">
                                <ul>
                                    <li class="rs-breadcumb-item">
                                        <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
                                        <span class="rs-breadcrumb-icon">
                                            <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path>
                                            </svg>
                                        </span>
                                    </li>
                                    <li class="rs-breadcumb-item" aria-current="page">{{ __('Adhésion') }}</li>
                                </ul>
                            </nav>
                        </div>
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">{{ __('Adhésion') }}</h1>
                            <span class="rs-breadcrumb-line"></span>
                        </div>
                        <p class="rs-breadcrumb-desc">{{ __('Rejoignez le CREDS en complétant votre formulaire d’affiliation.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-contact-area rs-contact-four section-space-bottom">
        <div class="container">
            @if (session()->has('success'))
                <div class="alert alert-success" role="status">{{ session('success') }}</div>
            @endif

            <div class="alert alert-info" role="note">
                {{ __('Les champs marqués d’un astérisque (*) sont obligatoires. Les frais indiqués sont ceux du formulaire d’affiliation et peuvent être modifiés ultérieurement par circulaire.') }}
            </div>

            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="rs-contact-form membership-form-panel">
                        <div class="section-title-wrapper mb-30">
                            <h3 class="rs-contact-form-title rs-split-text-enable split-in-left mb-10">{{ __('Formulaire d’affiliation') }}</h3>
                            <p class="membership-panel-desc mb-0">{{ __('Les informations de votre dossier seront transmises aux instances compétentes du CREDS.') }}</p>
                        </div>
                        <form wire:submit="submit" class="d-grid gap-4"
                            x-data
                            x-on:membership-form-invalid.window="setTimeout(() => {
                                const field = $el.querySelector('.is-invalid, [aria-invalid=true]');
                                const target = field || $el.querySelector('.text-danger, .invalid-feedback');
                                if (! target) return;
                                (target.closest('.form-check, .col-md-6, .col-md-4, .col-12, section') || target).scrollIntoView({ behavior: 'smooth', block: 'center' });
                                if (field && field.type !== 'file') field.focus({ preventScroll: true });
                            }, 80)">
                        <div style="position:absolute;left:-9999px" aria-hidden="true">
                            <input type="text" wire:model="fax" tabindex="-1" autocomplete="off">
                        </div>
                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-4">{{ __('I. Identification du candidat') }}</h2>
                            <div class="d-grid gap-4">
                                <fieldset class="membership-fieldset">
                                    <legend>{{ __('Type de candidat *') }}</legend>
                                    <div class="d-flex flex-wrap gap-4">
                                        @foreach (\App\Models\MembershipApplication::CANDIDATE_TYPES as $value => $label)
                                            <label class="form-check">
                                                <input class="form-check-input" type="radio" wire:model="candidate_type" value="{{ $value }}">
                                                <span class="form-check-label">{{ __($label) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('candidate_type') <div class="text-danger small">{{ $message }}</div> @enderror
                                </fieldset>

                                @if ($candidate_type === 'organization')
                                    <fieldset class="membership-fieldset">
                                        <legend>{{ __('Informations sur l’organisation') }}</legend>
                                        <div class="row g-3">
                                            <div class="col-md-8">
                                                <label class="form-label" for="organization_name">{{ __('Nom de la personne morale *') }}</label>
                                                <input id="organization_name" class="form-control @error('organization_name') is-invalid @enderror" wire:model.blur="organization_name">
                                                @error('organization_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label" for="acronym">{{ __('Sigle') }}</label>
                                                <input id="acronym" class="form-control @error('acronym') is-invalid @enderror" wire:model.blur="acronym">
                                                @error('acronym') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="legal_status">{{ __('Statut juridique') }}</label>
                                                <input id="legal_status" class="form-control @error('legal_status') is-invalid @enderror" wire:model.blur="legal_status">
                                                @error('legal_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="registration_number">{{ __('Numéro d’enregistrement') }}</label>
                                                <input id="registration_number" class="form-control @error('registration_number') is-invalid @enderror" wire:model.blur="registration_number">
                                                @error('registration_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </fieldset>
                                @endif

                                <fieldset class="membership-fieldset">
                                    <legend>{{ __('Identité personnelle') }}</legend>
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label" for="last_name">{{ __('Nom *') }}</label>
                                            <input id="last_name" class="form-control @error('last_name') is-invalid @enderror" wire:model.blur="last_name" autocomplete="family-name">
                                            @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="post_name">{{ __('Postnom') }}</label>
                                            <input id="post_name" class="form-control @error('post_name') is-invalid @enderror" wire:model.blur="post_name">
                                            @error('post_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="first_name">{{ __('Prénom *') }}</label>
                                            <input id="first_name" class="form-control @error('first_name') is-invalid @enderror" wire:model.blur="first_name" autocomplete="given-name">
                                            @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <fieldset>
                                                <legend class="form-label">{{ __('Sexe *') }}</legend>
                                                <div class="d-flex flex-wrap gap-3">
                                                    <label class="form-check">
                                                        <input id="sex-female" class="form-check-input @error('sex') is-invalid @enderror" type="radio" wire:model.live="sex" value="female">
                                                        <span class="form-check-label">{{ __('Féminin') }}</span>
                                                    </label>
                                                    <label class="form-check">
                                                        <input id="sex-male" class="form-check-input @error('sex') is-invalid @enderror" type="radio" wire:model.live="sex" value="male">
                                                        <span class="form-check-label">{{ __('Masculin') }}</span>
                                                    </label>
                                                </div>
                                                @error('sex') <div class="text-danger small">{{ $message }}</div> @enderror
                                            </fieldset>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="birth_date">{{ __('Date de naissance *') }}</label>
                                            <input id="birth_date" type="date" class="form-control @error('birth_date') is-invalid @enderror" wire:model="birth_date">
                                            @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="nationality">{{ __('Nationalité *') }}</label>
                                            <input id="nationality" class="form-control @error('nationality') is-invalid @enderror" wire:model.blur="nationality" autocomplete="country-name">
                                            @error('nationality') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </fieldset>

                                <fieldset class="membership-fieldset">
                                    <legend>{{ __('Situation professionnelle') }}</legend>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label" for="profession">{{ __('Profession *') }}</label>
                                            <input id="profession" class="form-control @error('profession') is-invalid @enderror" wire:model.blur="profession">
                                            @error('profession') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="institution">{{ __('Institution') }}</label>
                                            <input id="institution" class="form-control @error('institution') is-invalid @enderror" wire:model.blur="institution">
                                            @error('institution') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="function">{{ __('Fonction') }}</label>
                                            <input id="function" class="form-control @error('function') is-invalid @enderror" wire:model.blur="function">
                                            @error('function') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </fieldset>

                                <fieldset class="membership-fieldset">
                                    <legend>{{ __('Adresse et coordonnées') }}</legend>
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label" for="address">{{ __('Adresse *') }}</label>
                                            <input id="address" class="form-control @error('address') is-invalid @enderror" wire:model.blur="address" autocomplete="street-address">
                                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="city">{{ __('Ville *') }}</label>
                                            <input id="city" class="form-control @error('city') is-invalid @enderror" wire:model.blur="city" autocomplete="address-level2">
                                            @error('city') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="province">{{ __('Province *') }}</label>
                                            <input id="province" class="form-control @error('province') is-invalid @enderror" wire:model.blur="province" autocomplete="address-level1">
                                            @error('province') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label" for="country">{{ __('Pays *') }}</label>
                                            <input id="country" class="form-control @error('country') is-invalid @enderror" wire:model.blur="country" autocomplete="country-name">
                                            @error('country') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="phone">{{ __('Téléphone *') }}</label>
                                            <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror" wire:model.blur="phone" autocomplete="tel">
                                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="email">{{ __('Adresse e-mail *') }}</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" wire:model.blur="email" autocomplete="email">
                                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="website">{{ __('Site web') }}</label>
                                            <input id="website" type="url" class="form-control @error('website') is-invalid @enderror" wire:model.blur="website" placeholder="{{ __('https://') }}">
                                            @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('II. Catégorie d’affiliation') }}</h2>
                            <p>{{ __('Je sollicite mon affiliation au CREDS/ASBL en qualité de :') }}</p>
                            <div class="row g-2">
                                @foreach (\App\Models\MembershipApplication::MEMBERSHIP_CATEGORIES as $value => $label)
                                    @if ($candidate_type !== 'organization' || in_array($value, \App\Models\MembershipApplication::ORGANIZATION_MEMBERSHIP_CATEGORIES, true))
                                        <div class="col-md-6">
                                            <label class="form-check">
                                                <input class="form-check-input" type="radio" wire:model="membership_category" value="{{ $value }}">
                                                <span class="form-check-label">{{ __($label) }}</span>
                                            </label>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                            @error('membership_category') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('III. Domaines d’intérêt ou d’expertise') }}</h2>
                            <p>{{ __('Le candidat souhaite contribuer dans les domaines suivants :') }}</p>
                            <div class="row g-2">
                                @foreach (\App\Models\MembershipApplication::EXPERTISE_AREAS as $value => $label)
                                    <div class="col-md-6">
                                        <label class="form-check">
                                            <input class="form-check-input" type="checkbox" wire:model="expertise_areas" value="{{ $value }}">
                                            <span class="form-check-label">{{ __($label) }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            @error('expertise_areas') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            @error('expertise_areas.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            @if (in_array('other', $expertise_areas, true))
                                <div class="mt-3">
                                    <label class="form-label" for="other_expertise">{{ __('Autre domaine *') }}</label>
                                    <input id="other_expertise" class="form-control @error('other_expertise') is-invalid @enderror" wire:model.blur="other_expertise">
                                    @error('other_expertise') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            @endif
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('IV. Conditions d’adhésion') }}</h2>
                            <p>{{ __('Je soussigné(e), certifie :') }}</p>
                            <div class="d-grid gap-2">
                                @foreach (\App\Models\MembershipApplication::MEMBERSHIP_CONDITIONS as $value => $label)
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model="membership_conditions" value="{{ $value }}">
                                        <span class="form-check-label">{{ __($label) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('membership_conditions') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            @error('membership_conditions.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('V. Engagement financier') }}</h2>
                            <p>{{ __('Je m’engage à :') }}</p>
                            <div class="d-grid gap-2">
                                @foreach (\App\Models\MembershipApplication::FINANCIAL_COMMITMENTS as $value => $label)
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model="financial_commitments" value="{{ $value }}">
                                        <span class="form-check-label">{{ __($label) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('financial_commitments') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            @error('financial_commitments.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('VI. Frais d’affiliation et avantages') }}</h2>
                            <p class="fw-semibold">{{ __('Frais actuels (modifiables plus tard par circulaire)') }}</p>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">{{ __('Catégorie') }}</th>
                                            <th scope="col">{{ __('Frais d’affiliation') }}</th>
                                            <th scope="col">{{ __('Contribution annuelle') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>{{ __('Membre effectif') }}</td><td>{{ __('30 USD') }}</td><td>{{ __('50 USD') }}</td></tr>
                                        <tr><td>{{ __('Étudiant chercheur') }}</td><td>{{ __('10 USD') }}</td><td>{{ __('20 USD') }}</td></tr>
                                        <tr><td>{{ __('Membre d’honneur') }}</td><td>{{ __('Symbolique ou exonéré') }}</td><td>{{ __('Facultatif') }}</td></tr>
                                        <tr><td>{{ __('Membre sympathisant') }}</td><td>{{ __('100 USD') }}</td><td>{{ __('500 USD') }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <h3 class="h6 mt-4">{{ __('Les frais d’affiliation donnent droit à :') }}</h3>
                            <ul>
                                <li>{{ __('Une carte de membre numérique ;') }}</li>
                                <li>{{ __('Une carte physique sous forme de badge ;') }}</li>
                                <li>{{ __('L’inscription au registre officiel des membres ;') }}</li>
                                <li>{{ __('L’accès aux activités scientifiques, formations et conférences du CREDS ;') }}</li>
                                <li>{{ __('La participation aux activités communautaires du CREDS.') }}</li>
                            </ul>
                            <h3 class="h6 mt-4">{{ __('Différenciation des badges') }}</h3>
                            <p class="mb-2">{{ __('Les badges des membres sont différenciés selon la catégorie :') }}</p>
                            <ul class="mb-0">
                                <li>{{ __('Badge vert : Membres effectifs ;') }}</li>
                                <li>{{ __('Badge bleu : Étudiants chercheurs ;') }}</li>
                                <li>{{ __('Badge doré : Membres d’honneur ;') }}</li>
                                <li>{{ __('Badge gris : Membres sympathisants.') }}</li>
                            </ul>
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('VII. Participation aux organes du CREDS') }}</h2>
                            <p>{{ __('Le candidat peut solliciter son intégration dans :') }}</p>
                            <div class="d-grid gap-2">
                                @foreach (\App\Models\MembershipApplication::PARTICIPATION_ORGANS as $value => $label)
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" wire:model="participation" value="{{ $value }}">
                                        <span class="form-check-label">{{ __($label) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('participation.*') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('VIII. Pièces à joindre') }}</h2>
                            <p>{{ __('Joignez les documents suivants à votre demande :') }}</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="document_identity">{{ __(\App\Models\MembershipApplication::DOCUMENT_LABELS['identity']) }} *</label>
                                    <input id="document_identity" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('documents.identity') is-invalid @enderror" wire:model="documents.identity">
                                    @error('documents.identity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="document_cv">{{ __(\App\Models\MembershipApplication::DOCUMENT_LABELS['cv']) }} *</label>
                                    <input id="document_cv" type="file" accept=".pdf,.doc,.docx" class="form-control @error('documents.cv') is-invalid @enderror" wire:model="documents.cv">
                                    @error('documents.cv') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="document_photos">{{ __(\App\Models\MembershipApplication::DOCUMENT_LABELS['photos']) }} * <span class="membership-help">{{ __('(une photo suffit, deux au maximum)') }}</span></label>
                                    <input id="document_photos" type="file" multiple accept=".jpg,.jpeg,.png" class="form-control @error('documents.photos') is-invalid @enderror @error('documents.photos.*') is-invalid @enderror" wire:model="documents.photos">
                                    @error('documents.photos') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                    @error('documents.photos.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="document_motivation">{{ __(\App\Models\MembershipApplication::DOCUMENT_LABELS['motivation']) }} *</label>
                                    <input id="document_motivation" type="file" accept=".pdf,.doc,.docx" class="form-control @error('documents.motivation') is-invalid @enderror" wire:model="documents.motivation">
                                    @error('documents.motivation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="document_payment_proof">{{ __(\App\Models\MembershipApplication::DOCUMENT_LABELS['payment_proof']) }} *</label>
                                    <input id="document_payment_proof" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('documents.payment_proof') is-invalid @enderror" wire:model="documents.payment_proof">
                                    @error('documents.payment_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="membership-help small mt-3">
                                {{ __('Fichiers PDF, DOC/DOCX ou images selon la pièce ; 10 Mo maximum par document et 5 Mo par photo.') }}
                            </div>
                            <div class="membership-help small mt-2" wire:loading wire:target="documents">{{ __('Chargement des fichiers…') }}</div>
                        </section>

                        <section class="membership-card p-4 p-md-5">
                            <h2 class="h4 mb-3">{{ __('IX. Déclaration du candidat') }}</h2>
                            <p>
                                {{ __('Je certifie exactes les informations fournies dans le présent formulaire et sollicite mon affiliation au Centre de Recherche en Environnement et Développement Social (CREDS/ASBL).') }}
                            </p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="declarant_name">{{ __('Nom et signature du candidat *') }}</label>
                                    <input id="declarant_name" class="form-control @error('declarant_name') is-invalid @enderror" wire:model.blur="declarant_name" autocomplete="name">
                                    @error('declarant_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="declared_at">{{ __('Date *') }}</label>
                                    <input id="declared_at" type="date" class="form-control @error('declared_at') is-invalid @enderror" wire:model="declared_at">
                                    @error('declared_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-check membership-declaration">
                                        <input id="declaration_accepted" class="form-check-input @error('declaration_accepted') is-invalid @enderror" type="checkbox" wire:model="declaration_accepted">
                                        <label class="form-check-label" for="declaration_accepted">
                                            {{ __('Je confirme l’exactitude des informations fournies et sollicite mon affiliation au CREDS/ASBL. *') }}
                                        </label>
                                    </div>
                                    @error('declaration_accepted') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </section>

                        @if ($errors->any())
                            @php($errorMessages = collect($errors->all())->unique()->values())
                            <div class="alert alert-danger mb-0" role="alert">
                                <p class="fw-semibold mb-2">
                                    <i class="ri-error-warning-line" aria-hidden="true"></i>
                                    {{ trans_choice('Votre demande n’a pas été envoyée : :count point est à corriger.|Votre demande n’a pas été envoyée : :count points sont à corriger.', $errorMessages->count(), ['count' => $errorMessages->count()]) }}
                                </p>
                                <ul class="small mb-2 ps-3">
                                    @foreach ($errorMessages->take(6) as $errorMessage)
                                        <li>{{ $errorMessage }}</li>
                                    @endforeach
                                    @if ($errorMessages->count() > 6)
                                        <li>{{ __('… et :count autre(s).', ['count' => $errorMessages->count() - 6]) }}</li>
                                    @endif
                                </ul>
                                <button type="button" class="btn btn-sm btn-outline-danger" x-on:click="$dispatch('membership-form-invalid')">
                                    {{ __('Aller au premier champ à corriger') }}
                                </button>
                            </div>
                        @endif

                        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                            <p class="membership-help mb-0">{{ __('Votre dossier sera transmis à l’administration du CREDS pour examen.') }}</p>
                            <button type="submit" class="rs-btn has-theme-yellow hover-white w-100" wire:loading.attr="disabled" wire:target="submit,documents">
                                <span wire:loading.remove wire:target="submit">{{ __('Envoyer ma demande') }}</span>
                                <span wire:loading wire:target="submit">{{ __('Envoi en cours…') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </section>
</main>
