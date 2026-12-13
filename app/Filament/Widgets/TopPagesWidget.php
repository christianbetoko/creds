<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

/** Pages les plus consultées sur 30 jours. */
class TopPagesWidget extends Widget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.top-pages';

    public static function canView(): bool
    {
        return TrafficStatsWidget::canView();
    }

    public function getPages(): array
    {
        return DB::table('page_views')->where('date', '>=', now()->subDays(29)->toDateString())
            ->selectRaw('path, SUM(views) as total')->groupBy('path')->orderByDesc('total')->limit(10)
            ->get()->map(fn ($r) => ['path' => $r->path, 'total' => (int) $r->total])->all();
    }
}
