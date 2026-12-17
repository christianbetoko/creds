<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center mb-40">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="mt-20">
                        <a class="cp-btn cp-btn-primary" href="#formulaire">{{ $c['form_title'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                        <a class="cp-btn cp-btn-outline" href="{{ route('navigation.appels-projets') }}">{{ __('Explorer les opportunités') }}</a>
                    </div>
                </div>
            </div>
            <h3 class="cp-title text-center mb-30" style="font-size:26px">{{ $c['mechanisms_title'] }}</h3>
            @include('livewire.institutional._cards', ['items' => $c['mechanisms']])
            @if ($c['procedures_note'])
                <p class="cp-empty text-center mt-30">{{ $c['procedures_note'] }}</p>
            @endif
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <h2 class="cp-title text-center mb-40">{{ $c['calls_title'] }}</h2>
            @if ($calls->isEmpty())
                <p class="cp-empty text-center">{{ $c['calls_empty'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($calls as $call)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                <span class="ct-status">{{ __('Ouvert') }}</span>
                                <h3><a href="{{ route('opportunities.show', $call->slug) }}">{{ $call->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($call->organisation)<span><i class="ri-building-line"></i> {{ $call->organisation }}</span>@endif
                                    @if ($call->deadline)<span><i class="ri-calendar-line"></i> {{ __('Date limite : :date', ['date' => $call->deadline->translatedFormat(__('j F Y'))]) }}</span>@endif
                                </div>
                                <a class="cp-link" href="{{ route('opportunities.show', $call->slug) }}">{{ __('Voir l’appel') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-cta" id="formulaire">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <h2 class="text-center">{{ $c['form_title'] }}</h2>
                    <p class="text-center">{{ $c['form_text'] }}</p>
                    <div style="background:#fff;color:#000;border-radius:var(--cx-r-md);padding:24px">
                        <livewire:collaboration-form kind="funding" page="mobilisation-ressources" :key="'collab-funding'" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
