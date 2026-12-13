<?php

namespace App\Filament\Widgets;

use App\Models\NewsletterSubscriber;
use App\Models\Publication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat as Card;
use Illuminate\Support\Facades\DB;

/** Indicateurs « numériques » du tableau de bord (PAGE 40) : fréquentation, téléchargements, abonnés. */
class TrafficStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Fréquentation du site';

    public static function canView(): bool
    {
        return in_array(auth()->user()?->role, ['admin', 'editor', 'communication'], true);
    }

    protected function getStats(): array
    {
        $views = fn (int $days) => (int) DB::table('page_views')->where('date', '>=', now()->subDays($days - 1)->toDateString())->sum('views');

        $chart = DB::table('page_views')->where('date', '>=', now()->subDays(13)->toDateString())
            ->selectRaw('date, SUM(views) as total')->groupBy('date')->orderBy('date')->pluck('total', 'date');
        $series = collect(range(13, 0))->map(fn ($d) => (int) ($chart[now()->subDays($d)->toDateString()] ?? 0))->all();

        return [
            Card::make('Pages vues aujourd’hui', number_format($views(1), 0, ',', ' '))->chart($series)->color('success'),
            Card::make('Pages vues — 7 jours', number_format($views(7), 0, ',', ' ')),
            Card::make('Pages vues — 30 jours', number_format($views(30), 0, ',', ' ')),
            Card::make('Téléchargements de publications', number_format((int) Publication::sum('downloads'), 0, ',', ' ')),
            Card::make('Abonnés à la newsletter', number_format(NewsletterSubscriber::where('status', 'subscribed')->count(), 0, ',', ' ')),
        ];
    }
}
