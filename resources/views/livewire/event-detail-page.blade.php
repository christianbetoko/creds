<main class="bg-primary">
    @php
        $shareUrl = route('events.show', $event->slug);
        $shareDescription = $event->summaryText(200);
        $shareImage = $event->imageUrl() ?? asset('creds.png');
        $where = $event->is_online ? __('En ligne') : ($event->location ?: __('Lieu à préciser'));
        $c = [
            'breadcrumb_label' => __('Agenda'),
            'title' => $event->title,
            'subtitle' => $event->dateRangeLabel().' · '.$where,
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="event">
        <meta property="og:site_name" content="CREDS">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:title" content="{{ $event->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $shareImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $event->title }}">
        <meta name="twitter:description" content="{{ $shareDescription }}">
        <meta name="twitter:image" content="{{ $shareImage }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .evd-side{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;position:sticky;top:100px}
        .evd-side ul{list-style:none;padding:0;margin:0 0 18px;display:flex;flex-direction:column;gap:14px}
        .evd-side li{display:flex;gap:12px;font-size:15px}
        .evd-side li i{color:var(--rs-theme-blue);font-size:20px}
        .evd-prog{border-left:3px solid var(--rs-theme-blue);padding-left:18px;display:flex;flex-direction:column;gap:18px}
        .evd-prog .slot{position:relative}
        .evd-prog .slot:before{content:"";position:absolute;left:-26px;top:6px;width:14px;height:14px;border-radius:50%;background:var(--rs-theme-green-two);border:3px solid #fff;box-shadow:0 0 0 2px var(--rs-theme-blue)}
        .evd-prog time{font-weight:700;color:var(--rs-theme-blue)}
        .evd-share a{display:inline-flex;width:40px;height:40px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;align-items:center;justify-content:center;margin-right:8px;font-size:18px}
        .evd-count{display:flex;gap:12px;margin:0 0 18px}
        .evd-count div{background:#f5f8ff;border-radius:var(--cx-r-sm);padding:8px 12px;text-align:center;flex:1}
        .evd-count strong{display:block;font-size:24px;color:var(--rs-theme-blue)}
        .evd-count span{font-size:12px;text-transform:uppercase}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if ($event->imageUrl())
                        <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif

                    <span class="cp-eyebrow">{{ $typeModel->name ?? '' }}</span>
                    <h2 class="cp-title">{{ $event->title }}</h2>

                    @if ($event->summary)
                        <p style="font-size:18px">{{ $event->summary }}</p>
                    @endif

                    @if ($event->description)
                        <div class="mb-40">{!! str((string) $event->description)->sanitizeHtml() !!}</div>
                    @endif

                    @if (! empty($event->speakers))
                        <h3 class="cp-title" style="font-size:24px">{{ __('Intervenants') }}</h3>
                        <div class="row g-3 mb-40">
                            @foreach ($event->speakers as $s)
                                <div class="col-md-6">
                                    <div class="cp-card cp-card-light" style="height:100%">
                                        <strong>{{ $s['name'] ?? '' }}</strong>
                                        @if (! empty($s['role']))<div class="small">{{ $s['role'] }}</div>@endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if (! empty($event->program))
                        <h3 class="cp-title" style="font-size:24px">{{ __('Programme') }}</h3>
                        <div class="evd-prog mb-40">
                            @foreach ($event->program as $slot)
                                <div class="slot">
                                    @if (! empty($slot['time']))<time>{{ $slot['time'] }}</time>@endif
                                    <h5 class="mb-1">{{ $slot['title'] ?? '' }}</h5>
                                    @if (! empty($slot['speaker']))<div class="small">{{ $slot['speaker'] }}</div>@endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($event->registration_enabled)
                        <h3 class="cp-title" style="font-size:24px">{{ __('Inscription') }}</h3>
                        @if ($event->registration_url && $event->registrationOpen())
                            <a class="cp-btn cp-btn-primary" href="{{ $event->registration_url }}" target="_blank" rel="noopener">{{ __('S’inscrire en ligne') }}</a>
                        @else
                            <livewire:event-registration-form :event="$event" :key="'reg-'.$event->id" />
                        @endif
                    @endif
                </div>

                <div class="col-lg-4">
                    <aside class="evd-side">
                        @if (! $event->isPast())
                            <div class="evd-count" data-countdown="{{ $event->starts_at->toIso8601String() }}">
                                <div><strong data-u="d">–</strong><span>{{ __('jours') }}</span></div>
                                <div><strong data-u="h">–</strong><span>{{ __('heures') }}</span></div>
                                <div><strong data-u="m">–</strong><span>{{ __('min') }}</span></div>
                            </div>
                        @else
                            <p class="cp-badge mb-3"><span>{{ __('Événement terminé') }}</span></p>
                        @endif

                        <ul>
                            <li><i class="ri-calendar-line"></i><span>{{ $event->dateRangeLabel() }}</span></li>
                            @if ($event->timeLabel())<li><i class="ri-time-line"></i><span>{{ $event->timeLabel() }}</span></li>@endif
                            <li><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-line' }}"></i><span>{{ $where }}</span></li>
                            @if ($event->seatsLeft() !== null)<li><i class="ri-user-line"></i><span>{{ __(':count place(s) restante(s)', ['count' => $event->seatsLeft()]) }}</span></li>@endif
                        </ul>

                        @if ($event->is_online && $event->online_url && ! $event->isPast())
                            <a class="cp-btn cp-btn-primary mb-2 w-100 text-center" href="{{ $event->online_url }}" target="_blank" rel="noopener">{{ __('Rejoindre en ligne') }}</a>
                        @endif
                        @if (! $event->isPast())
                            <a class="cp-btn cp-btn-outline mb-2 w-100 text-center" href="{{ route('events.ics', $event->slug) }}">{{ __('Ajouter au calendrier (.ics)') }}</a>
                            <a class="cp-btn cp-btn-outline mb-3 w-100 text-center" href="{{ $event->googleCalendarUrl() }}" target="_blank" rel="noopener">{{ __('Google Agenda') }}</a>
                        @endif

                        <div class="evd-share">
                            <strong class="d-block mb-2">{{ __('Partager') }}</strong>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('Facebook') }}"><i class="ri-facebook-fill"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($event->title) }}" target="_blank" rel="noopener" aria-label="{{ __('X') }}"><i class="ri-twitter-x-fill"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('LinkedIn') }}"><i class="ri-linkedin-fill"></i></a>
                            <a href="https://wa.me/?text={{ urlencode($event->title.' '.$shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('WhatsApp') }}"><i class="ri-whatsapp-fill"></i></a>
                        </div>
                    </aside>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <h3 class="cp-title mt-60 mb-30">{{ __('Autres rendez-vous à venir') }}</h3>
                <div class="row g-4">
                    @foreach ($related as $r)
                        <div class="col-lg-4 col-md-6">
                            @include('partials.event-card', ['event' => $r, 'typeMap' => \App\Models\EventType::all()->keyBy('slug'), 'c' => ['details_label' => __('Voir le programme'), 'register_label' => __('S’inscrire')]])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if (! $event->isPast())
        <script>
            document.querySelectorAll('[data-countdown]').forEach(function (el) {
                var t = new Date(el.dataset.countdown).getTime();
                function tick() {
                    var s = Math.max(0, Math.floor((t - Date.now()) / 1000));
                    el.querySelector('[data-u=d]').textContent = Math.floor(s / 86400);
                    el.querySelector('[data-u=h]').textContent = Math.floor(s % 86400 / 3600);
                    el.querySelector('[data-u=m]').textContent = Math.floor(s % 3600 / 60);
                }
                tick(); setInterval(tick, 30000);
            });
        </script>
    @endif
</main>
