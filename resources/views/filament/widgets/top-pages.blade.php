<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Pages les plus consultées (30 jours)</x-slot>
        <x-slot name="description">Comptage anonyme, sans cookie ni adresse IP.</x-slot>
        @php($pages = $this->getPages())
        @if (empty($pages))
            <p class="text-sm text-gray-500">Pas encore de données de fréquentation.</p>
        @else
            @php($max = max(array_column($pages, 'total')) ?: 1)
            <div class="space-y-2">
                @foreach ($pages as $p)
                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ url($p['path']) }}" target="_blank" class="w-1/2 truncate font-mono text-primary-600">{{ $p['path'] }}</a>
                        <div class="flex-1 h-2 rounded bg-gray-100 dark:bg-white/10"><div class="h-2 rounded bg-primary-500" style="width: {{ round($p['total'] / $max * 100) }}%"></div></div>
                        <span class="w-16 text-right">{{ number_format($p['total'], 0, ',', ' ') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
