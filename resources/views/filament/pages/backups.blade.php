<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">Sauvegardes disponibles</x-slot>
        <x-slot name="description">Une sauvegarde complète (base de données + fichiers téléversés) est faite automatiquement chaque nuit à 2 h 30 ; les 14 dernières sont conservées. Pensez à copier régulièrement une sauvegarde hors du serveur.</x-slot>

        @php($backups = $this->getBackups())
        @if (empty($backups))
            <p class="text-sm text-gray-500">Aucune sauvegarde pour le moment. Utilisez le bouton « Lancer une sauvegarde maintenant ».</p>
        @else
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500">
                        <th class="py-2">Fichier</th><th class="py-2">Date</th><th class="py-2">Taille</th><th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($backups as $b)
                        <tr class="border-t border-gray-200 dark:border-white/10">
                            <td class="py-2 font-mono">{{ $b['name'] }}</td>
                            <td class="py-2">{{ $b['date'] }}</td>
                            <td class="py-2">{{ $b['size'] }}</td>
                            <td class="py-2 text-right">
                                <x-filament::button size="sm" color="gray" icon="heroicon-o-arrow-down-tray" wire:click="download('{{ $b['name'] }}')">Télécharger</x-filament::button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </x-filament::section>
</x-filament-panels::page>
