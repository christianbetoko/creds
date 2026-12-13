<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    @if (! empty($c['btn_label']))
                        <div class="mt-20"><a class="cp-btn cp-btn-primary" href="{{ str_starts_with($c['btn_url'], '#') ? $c['btn_url'] : url($c['btn_url']) }}">{{ $c['btn_label'] }}</a></div>
                    @endif
                </div>
            </div>

            @if (! empty($c['topics']))
                @if (! empty($c['topics_title']))<h3 class="cp-title text-center mt-50 mb-30" style="font-size:26px">{{ $c['topics_title'] }}</h3>@endif
                <div class="row g-4 justify-content-center mt-1">
                    @foreach ($c['topics'] as $t)
                        <div class="col-lg-3 col-md-6">
                            <div class="cp-card cp-card-light" style="height:100%">
                                <div class="cp-icon"><i class="{{ $t['icon'] ?? 'ri-book-open-line' }}"></i></div>
                                <h5>{{ $t['name'] ?? '' }}</h5>
                                @if (! empty($t['text']))<p style="margin:0;font-size:14px">{{ $t['text'] }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-space pt-0" id="catalogue">
        <div class="container">
            <div class="ct-nav">
                <a href="{{ route('navigation.formations') }}" @class(['active' => $slug === 'formations'])>{{ __('Tout le catalogue') }}</a>
                @foreach ($siblings as $s)
                    <a href="{{ route('navigation.'.$s->page) }}" @class(['active' => $s->slug === $slug])><i class="{{ $s->icon }}"></i> {{ $s->name }}</a>
                @endforeach
            </div>
            <div class="ct-bar" style="margin-top:0">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
            </div>

            <h3 class="cp-title mb-30" style="font-size:26px">{{ $c['catalog_title'] }}</h3>
            @if ($upcoming->isEmpty())
                <p class="cp-empty">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($upcoming as $training)
                        <div class="col-lg-4 col-md-6" wire:key="up-{{ $training->id }}">@include('livewire.partials.training-card')</div>
                    @endforeach
                </div>
            @endif

            @if ($past->isNotEmpty())
                <h3 class="cp-title mt-60 mb-30" style="font-size:26px">{{ $c['past_title'] }}</h3>
                <div class="row g-4">
                    @foreach ($past as $training)
                        <div class="col-lg-4 col-md-6" wire:key="past-{{ $training->id }}">@include('livewire.partials.training-card')</div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-cta">
        <div class="container text-center">
            <h2>{{ $c['cta_title'] }}</h2>
            <p>{{ $c['cta_text'] }}</p>
            <a class="cp-btn cp-btn-outline" href="{{ route('navigation.newsletter') }}">{{ $c['cta_button'] }}</a>
        </div>
    </section>
</main>
