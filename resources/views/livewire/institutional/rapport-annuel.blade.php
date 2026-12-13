<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
                <div class="col-lg-5">
                    <div class="cp-obj">
                        <span class="cp-icon"><i class="ri-file-chart-line" aria-hidden="true"></i></span>
                        <h3>{{ $c['contents_title'] }}</h3>
                        <ul class="cp-list">
                            @foreach (preg_split('/\R/', (string) $c['contents']) as $line)
                                @if (filled(trim($line)))<li>{{ trim($line) }}</li>@endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <h2 class="cp-title text-center mb-40">{{ $c['reports_title'] }}</h2>
            @if ($reports->isEmpty())
                <p class="cp-empty text-center">{{ $c['reports_empty'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($reports as $report)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($report->coverUrl())<img class="ct-thumb" src="{{ $report->coverUrl() }}" alt="{{ $report->title }}" loading="lazy">@endif
                                @if ($report->year)<span class="ct-tag">{{ $report->year }}</span>@endif
                                <h3>{{ $report->title }}</h3>
                                @if ($report->description)<p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit($report->description, 140) }}</p>@endif
                                @if ($report->file || $report->url)
                                    <a class="cp-link" href="{{ route('resources.download', $report) }}" @if (! $report->file) target="_blank" rel="noopener" @endif>
                                        {{ $report->file ? __('Télécharger le rapport') : __('Consulter le rapport') }} <i class="ri-download-2-line"></i>
                                    </a>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="row g-5 align-items-center">
                <div class="col-lg-7">
                    <h2 class="cp-title">{{ $c['transparency_title'] }}</h2>
                    <ul class="cp-list">
                        @foreach (preg_split('/\R/', (string) $c['transparency']) as $line)
                            @if (filled(trim($line)))<li style="color:#fff">{{ trim($line) }}</li>@endif
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a class="cp-btn cp-btn-primary" href="{{ route('impact') }}">{{ __('Voir les indicateurs d’impact') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
