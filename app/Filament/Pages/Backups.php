<?php

namespace App\Filament\Pages;

use App\Console\Commands\BackupCommand;
use App\Filament\Support\Menu;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use UnitEnum;

/** Liste et téléchargement des sauvegardes (réservé à l'administrateur technique). */
class Backups extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-circle-stack';

    protected static string|UnitEnum|null $navigationGroup = Menu::PARAMETRES;

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Sauvegardes';

    protected static ?string $title = 'Sauvegardes';

    protected string $view = 'filament.pages.backups';

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backup')->label('Lancer une sauvegarde maintenant')->icon('heroicon-o-arrow-down-tray')
                ->requiresConfirmation()
                ->modalDescription('La sauvegarde de la base et des fichiers peut prendre quelques instants.')
                ->action(function () {
                    try {
                        Artisan::call('creds:backup', ['--keep' => 14]);
                        Notification::make()->success()->title('Sauvegarde terminée')->send();
                    } catch (\Throwable $e) {
                        report($e);
                        Notification::make()->danger()->title('Échec de la sauvegarde')->body($e->getMessage())->send();
                    }
                }),
        ];
    }

    public function getBackups(): array
    {
        return collect(File::glob(BackupCommand::directory().'/creds-*'))
            ->map(fn (string $path) => [
                'name' => basename($path),
                'size' => $this->humanSize(filesize($path)),
                'date' => Carbon::createFromTimestamp(filemtime($path))->format('d/m/Y H:i'),
                'time' => filemtime($path),
            ])
            ->sortByDesc('time')->values()->all();
    }

    public function download(string $name): BinaryFileResponse
    {
        abort_unless(static::canAccess(), 403);
        abort_unless(preg_match('/^creds-(db|fichiers)-[0-9_-]+\.(sql\.gz|zip)$/', $name) === 1, 404);

        $path = BackupCommand::directory().'/'.$name;
        abort_unless(is_file($path), 404);

        return response()->download($path);
    }

    private function humanSize(int $bytes): string
    {
        $units = ['o', 'Ko', 'Mo', 'Go'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1).' '.$units[$i];
    }
}
