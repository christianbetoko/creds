<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

/** Courbe des pages vues par jour (comptage anonyme, voir TrackPageView). */
class VisitsChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Pages vues par jour';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    public static function canView(): bool
    {
        return TrafficStatsWidget::canView();
    }

    protected function getFilters(): ?array
    {
        return ['7' => '7 jours', '30' => '30 jours', '90' => '90 jours'];
    }

    protected function getData(): array
    {
        $days = (int) ($this->filter ?: 30);
        $from = now()->subDays($days - 1)->startOfDay();

        $totals = DB::table('page_views')->where('date', '>=', $from->toDateString())
            ->selectRaw('date, SUM(views) as total')->groupBy('date')->pluck('total', 'date');

        $labels = [];
        $values = [];
        for ($date = $from->copy(); $date->lte(now()); $date->addDay()) {
            $labels[] = $date->format('d/m');
            $values[] = (int) ($totals[$date->toDateString()] ?? 0);
        }

        return [
            'datasets' => [[
                'label' => 'Pages vues',
                'data' => $values,
                'fill' => true,
                'tension' => 0.3,
            ]],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
