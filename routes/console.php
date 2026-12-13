<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Sauvegarde automatique chaque nuit (nécessite la tâche cron « php artisan schedule:run » sur le serveur).
Schedule::command('creds:backup --keep=14')->dailyAt('02:30')->withoutOverlapping();
