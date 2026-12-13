<div class="col-lg-4 col-md-6" wire:key="o-{{ $o->id }}">
    <article class="op-card">
        <span class="op-tag">{{ $o->type?->name }}</span>
        <span class="op-status {{ $o->isClosed() ? 'closed' : '' }}">{{ $o->isClosed() ? __('Clôturé') : __('Ouvert') }}</span>
        <h3><a href="{{ route('opportunities.show', $o->slug) }}">{{ $o->title }}</a></h3>
        <div class="op-meta">
            @if ($o->organisation)<span><i class="ri-building-line"></i> {{ $o->organisation }}</span>@endif
            @if ($o->location)<span><i class="ri-map-pin-line"></i> {{ $o->location }}</span>@endif
            @if ($o->deadline)<span><i class="ri-calendar-line"></i> {{ $o->deadline->translatedFormat('j F Y') }}</span>@endif
        </div>
        <p style="margin:0;font-size:15px">{{ $o->summaryText(150) }}</p>
        <a class="cp-link" href="{{ route('opportunities.show', $o->slug) }}">{{ __('Voir le détail') }} <i class="ri-arrow-right-line"></i></a>
    </article>
</div>
