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
                    @php
                        $buttons = collect([1, 2])->filter(fn ($i) => ! empty($c['btn'.$i.'_label'] ?? null));
                    @endphp
                    <div class="mt-20 d-flex gap-3 justify-content-center flex-wrap">
                        @foreach ($buttons as $i)
                            @php($url = $c['btn'.$i.'_url'])
                            @continue($url === '#formulaire' && ! $formKind)
                            <a class="cp-btn {{ $i === 1 ? 'cp-btn-primary' : 'cp-btn-outline' }}" href="{{ str_starts_with($url, '#') ? $url : url($url) }}">{{ $c['btn'.$i.'_label'] }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            @if (! empty($c['topics']))
                <h3 class="cp-title text-center mt-50 mb-30" style="font-size:26px">{{ $c['topics_title'] }}</h3>
                <div class="row g-4 justify-content-center">
                    @foreach ($c['topics'] as $t)
                        <div class="col-lg-4 col-md-6">
                            <div class="cp-card cp-card-light" style="height:100%">
                                <div class="cp-icon"><i class="{{ $t['icon'] ?? 'ri-file-line' }}"></i></div>
                                <h5>{{ $t['name'] ?? '' }}</h5>
                                @if (! empty($t['text']))<p style="margin:0;font-size:14px">{{ $t['text'] }}</p>@endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-space pt-0" id="liste">
        <div class="container">
            @if ($siblings->count() > 1)
                <div class="ct-nav">
                    @foreach ($siblings as $s)
                        <a href="{{ route('navigation.'.$s->page) }}" @class(['active' => $s->slug === $slug])><i class="{{ $s->icon }}"></i> {{ $s->name }}</a>
                    @endforeach
                </div>
            @endif

            <h3 class="cp-title mb-30" style="font-size:26px">{{ $c['list_title'] }}</h3>
            @if ($entries->isEmpty())
                <p class="cp-empty">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($entries as $entry)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($entry->imageUrl())<img class="ct-thumb" src="{{ $entry->imageUrl() }}" alt="{{ $entry->title }}" loading="lazy">@endif
                                <h3><a href="{{ route('entries.show', $entry->slug) }}">{{ $entry->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($entry->happened_at)<span><i class="ri-calendar-line"></i> {{ $entry->happened_at->translatedFormat('F Y') }}</span>@endif
                                    @if ($entry->location)<span><i class="ri-map-pin-line"></i> {{ $entry->location }}</span>@endif
                                </div>
                                <p style="margin:0;font-size:15px">{{ $entry->summaryText(140) }}</p>
                                <a class="cp-link" href="{{ route('entries.show', $entry->slug) }}">{{ __('En savoir plus') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($formKind)
        <section class="cp-cta" id="formulaire">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <h2 class="text-center">{{ $c['form_title'] }}</h2>
                        <p class="text-center">{{ $c['form_text'] }}</p>
                        <div style="background:#fff;color:#000;border-radius:var(--cx-r-md);padding:24px">
                            <livewire:collaboration-form :kind="$formKind" :page="$slug" :key="'collab-'.$slug" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
</main>
