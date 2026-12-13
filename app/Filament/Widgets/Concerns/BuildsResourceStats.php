<?php

namespace App\Filament\Widgets\Concerns;

use Filament\Resources\Resource;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Cartes de statistiques liées à une rubrique de l'admin : la carte n'apparaît que si
 * l'utilisateur a accès à cette rubrique (config/roles.php) et renvoie vers sa liste.
 */
trait BuildsResourceStats
{
    /** @param  class-string<resource>  $resource */
    protected function resourceStat(string $resource, string $label, int|string $value): ?Stat
    {
        if (! $resource::canViewAny()) {
            return null;
        }

        return Stat::make($label, is_int($value) ? self::number($value) : $value)
            ->url($resource::getUrl('index'));
    }

    protected static function number(int $value): string
    {
        return number_format($value, 0, ',', ' ');
    }

    /** @param  array<?Stat>  $stats */
    protected function visible(array $stats): array
    {
        return array_values(array_filter($stats));
    }
}
