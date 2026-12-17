<main class="bg-primary">
    @php
        $shareUrl = route('trainings.show', $training->slug);
        $shareDescription = $training->summaryText(200) ?: $training->title;
        $c = [
            'breadcrumb_label' => __('Formation'),
            'title' => $training->title,
            'subtitle' => trim(($training->type?->name ?? '').($training->dates() ? ' · '.$training->dates() : '')),
        ];
        $sections = [
            'Description' => $training->description,
            'Objectifs' => $training->objectives,
            'Public cible' => $training->audience,
            'Prérequis' => $training->prerequisites,
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $training->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $training->imageUrl() ?? asset('creds.png') }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 ct-prose">
                    @if ($training->imageUrl())
                        <img src="{{ $training->imageUrl() }}" alt="{{ $training->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif
                    @if ($training->summary)<p style="font-size:18px">{{ $training->summary }}</p>@endif
                    @foreach ($sections as $label => $text)
                        @if (filled($text))<h3>{{ $label }}</h3><p>{{ $text }}</p>@endif
                    @endforeach
                    @if ($training->fileUrl())
                        <p><a class="cp-btn cp-btn-outline" href="{{ $training->fileUrl() }}" target="_blank" rel="noopener"><i class="ri-download-2-line"></i> {{ __('Télécharger le programme') }}</a></p>
                    @endif

                    @if ($training->accepts_registrations)
                        <h3 id="inscription-titre">{{ __('Inscription') }}</h3>
                        @if ($training->registration_url && $training->canReceiveRegistrations())
                            <p><a class="cp-btn cp-btn-primary" href="{{ $training->registration_url }}" target="_blank" rel="noopener">{{ __('S’inscrire') }}</a></p>
                        @else
                            <livewire:training-registration-form :training="$training" :key="'reg-'.$training->id" />
                        @endif
                    @endif
                </div>
                <div class="col-lg-4">
                    <aside class="ct-side">
                        <ul>
                            @if ($training->dates())<li><i class="ri-calendar-line"></i><span><strong>{{ __('Dates') }}</strong><br>{{ $training->dates() }}</span></li>@endif
                            @if ($training->duration)<li><i class="ri-time-line"></i><span><strong>{{ __('Durée') }}</strong><br>{{ $training->duration }}</span></li>@endif
                            @if ($training->formatLabel())<li><i class="ri-computer-line"></i><span><strong>{{ __('Format') }}</strong><br>{{ $training->formatLabel() }}</span></li>@endif
                            @if ($training->location)<li><i class="ri-map-pin-line"></i><span><strong>{{ __('Lieu') }}</strong><br>{{ $training->location }}</span></li>@endif
                            @if ($training->trainer)<li><i class="ri-user-star-line"></i><span><strong>{{ __('Intervenant(s)') }}</strong><br>{{ $training->trainer }}</span></li>@endif
                            @if ($training->fee)<li><i class="ri-coin-line"></i><span><strong>{{ __('Frais') }}</strong><br>{{ $training->fee }}</span></li>@endif
                            @if ($training->seats)<li><i class="ri-group-line"></i><span><strong>{{ __('Places') }}</strong><br>{{ $training->seats }}</span></li>@endif
                            @if ($training->registration_deadline)<li><i class="ri-alarm-line"></i><span><strong>{{ __('Inscription avant le') }}</strong><br>{{ $training->registration_deadline->translatedFormat('j F Y') }}</span></li>@endif
                        </ul>
                        <div class="ct-share mb-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('Facebook') }}"><i class="ri-facebook-fill"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($training->title) }}" target="_blank" rel="noopener" aria-label="{{ __('X') }}"><i class="ri-twitter-x-fill"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('LinkedIn') }}"><i class="ri-linkedin-fill"></i></a>
                        </div>
                        <a class="cp-btn cp-btn-primary w-100 justify-content-center" href="{{ route('navigation.formations') }}">{{ __('Toutes les formations') }}</a>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
