<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ \App\Models\StaticPage::imageUrl($c['intro_image']) }}" alt="{{ $c['intro_title'] }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <h2 class="cp-title text-center mb-40">{{ $c['points_title'] }}</h2>
            @include('livewire.institutional._cards', ['items' => $c['points'], 'col' => 'col-lg-6'])
            @if (filled($c['conclusion'] ?? null))
                <blockquote class="cp-quote mt-5 mx-auto" style="max-width:900px">{{ $c['conclusion'] }}</blockquote>
            @endif
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['cta_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</main>
