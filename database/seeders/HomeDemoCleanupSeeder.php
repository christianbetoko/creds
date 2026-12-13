<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Stat;
use Illuminate\Database\Seeder;

/**
 * Supprime les données fictives créées par HomeDemoSeeder.
 * Les 8 programmes scientifiques sont conservés.
 *
 *     php artisan db:seed --class=HomeDemoCleanupSeeder
 */
class HomeDemoCleanupSeeder extends Seeder
{
    public function run(): void
    {
        Project::where('slug', 'like', 'demo-%')->delete();
        Publication::where('slug', 'like', 'demo-%')->delete();
        Event::where('slug', 'like', 'demo-%')->delete();
        Article::where('slug', 'like', 'demo-%')->delete();
        Partner::where('name', 'like', '%(démo)')->delete();
        Stat::where('link', 'like', '%#demo')->delete();
    }
}
