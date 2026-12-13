<article class="ct-card">
    @if ($training->imageUrl())<img class="ct-thumb" src="{{ $training->imageUrl() }}" alt="{{ $training->title }}" loading="lazy">@endif
    @if ($training->type)<span class="ct-tag">{{ $training->type->name }}</span>@endif
    @if ($training->isPast())
        <span class="ct-status muted">{{ __('Terminée') }}</span>
    @elseif ($training->canReceiveRegistrations())
        <span class="ct-status">{{ __('Inscriptions ouvertes') }}</span>
    @else
        <span class="ct-status soon">{{ __('Inscriptions closes') }}</span>
    @endif
    <h3><a href="{{ route('trainings.show', $training->slug) }}">{{ $training->title }}</a></h3>
    <div class="ct-meta">
        @if ($training->dates())<span><i class="ri-calendar-line"></i> {{ $training->dates() }}</span>@endif
        @if ($training->location)<span><i class="ri-map-pin-line"></i> {{ $training->location }}</span>@endif
        @if ($training->formatLabel())<span><i class="ri-computer-line"></i> {{ $training->formatLabel() }}</span>@endif
    </div>
    <p style="margin:0;font-size:15px">{{ $training->summaryText(140) }}</p>
    <a class="cp-link" href="{{ route('trainings.show', $training->slug) }}">{{ __('Détails') }} <i class="ri-arrow-right-line"></i></a>
</article>
