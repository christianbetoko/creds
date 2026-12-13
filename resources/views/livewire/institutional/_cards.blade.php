{{-- Grille de cartes à partir d'un répéteur [icon, name, text]. --}}
<div class="row g-4">
    @foreach ($items ?? [] as $i => $item)
        @continue(blank($item['name'] ?? null))
        <div class="{{ $col ?? 'col-lg-4 col-md-6' }}">
            <div class="cp-value">
                <span class="cp-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <span class="cp-icon"><i class="{{ $item['icon'] ?? 'ri-checkbox-circle-line' }}" aria-hidden="true"></i></span>
                <h3>{{ $item['name'] }}</h3>
                @if (filled($item['text'] ?? null))<p>{{ $item['text'] }}</p>@endif
            </div>
        </div>
    @endforeach
</div>
