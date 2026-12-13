<article class="ev-card">
    <div class="ev-media">
        @if ($event->imageUrl())
            <img src="{{ $event->imageUrl() }}" alt="{{ $event->title }}" loading="lazy">
        @else
            <i class="{{ $typeMap[$event->event_type]->icon ?? 'ri-calendar-event-line' }}"></i>
        @endif
        <div class="ev-date">
            <strong>{{ $event->starts_at->format('d') }}</strong>
            <span>{{ $event->starts_at->locale('fr')->translatedFormat('M Y') }}</span>
        </div>
    </div>
    <div class="ev-body">
        <span class="ev-type"><i class="{{ $typeMap[$event->event_type]->icon ?? 'ri-calendar-event-line' }}"></i>{{ $typeMap[$event->event_type]->name ?? $event->event_type }}</span>
        <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h3>
        <div class="ev-meta">
            <span><i class="ri-time-line"></i>{{ $event->dateRangeLabel() }}@if ($event->timeLabel()) · {{ $event->timeLabel() }}@endif</span>
            <span><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-line' }}"></i>{{ $event->is_online ? 'En ligne' : ($event->location ?: 'Lieu à préciser') }}</span>
        </div>
        <p style="margin:0;font-size:15px">{{ $event->summaryText(120) }}</p>
        <div class="ev-actions">
            <a class="cp-btn cp-btn-outline" href="{{ route('events.show', $event->slug) }}">{{ $c['details_label'] }}</a>
            @if (empty($archive) && $event->registrationOpen())
                <a class="cp-btn cp-btn-primary" href="{{ route('events.show', $event->slug) }}#inscription">{{ $c['register_label'] }}</a>
            @endif
        </div>
    </div>
</article>
