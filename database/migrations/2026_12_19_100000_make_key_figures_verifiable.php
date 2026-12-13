<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Chiffres clés réels : chaque chiffre est soit calculé depuis les contenus (source),
 * soit saisi à la main et affiché seulement une fois vérifié (verified_at + source_note).
 */
return new class extends Migration
{
    /** Copie figée des sources (App\Support\KeyFigures peut évoluer). */
    private const SOURCES = [
        'projects' => ['Projets de recherche', 'Research projects', 'bi bi-briefcase', '/projets', ['projet']],
        'publications' => ['Publications', 'Publications', 'bi bi-journal-text', '/articles', ['publication']],
        'researchers' => ['Chercheurs', 'Researchers', 'bi bi-people', '/chercheurs', ['chercheur']],
        'trained' => ['Personnes formées', 'People trained', 'bi bi-mortarboard', '/formations', ['formé', 'forme']],
        'partners' => ['Partenaires', 'Partners', 'bi bi-diagram-3', '/universites', ['partenaire']],
        'communities' => ['Communautés accompagnées', 'Communities supported', 'bi bi-house-heart', '/histoires-impact', ['communaut']],
    ];

    public function up(): void
    {
        Schema::table('stats', function (Blueprint $table) {
            $table->string('source', 30)->default('manual')->after('title_en');
            $table->string('source_note')->nullable()->after('number');
            $table->timestamp('verified_at')->nullable()->after('source_note');
            $table->unsignedInteger('sort_order')->default(0)->after('status');
        });

        Schema::table('trainings', function (Blueprint $table) {
            $table->unsignedInteger('trained_count')->nullable()->after('seats');
        });

        Schema::table('entries', function (Blueprint $table) {
            $table->unsignedInteger('communities_count')->nullable()->after('beneficiaries_en');
        });

        $now = now();
        $order = 0;

        foreach (self::SOURCES as $source => [$title, $titleEn, $icon, $link, $keywords]) {
            $order += 10;

            // Une statistique existante sur le même sujet devient calculée (son nombre saisi n'est plus utilisé).
            $existing = DB::table('stats')->where('source', 'manual')->get()
                ->first(fn ($stat) => collect($keywords)->contains(fn ($word) => str_contains(mb_strtolower($stat->title), $word)));

            if ($existing) {
                DB::table('stats')->where('id', $existing->id)->update(['source' => $source, 'sort_order' => $order, 'updated_at' => $now]);

                continue;
            }

            DB::table('stats')->insert([
                'title' => $title, 'title_en' => $titleEn, 'source' => $source, 'icon' => $icon, 'link' => $link,
                'number' => 0, 'status' => true, 'sort_order' => $order, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Les autres chiffres saisis à la main restent en place mais ne s'affichent plus tant qu'ils ne sont pas vérifiés.
        DB::table('stats')->where('source', 'manual')->update(['sort_order' => 100]);
    }

    public function down(): void
    {
        Schema::table('entries', fn (Blueprint $table) => $table->dropColumn('communities_count'));
        Schema::table('trainings', fn (Blueprint $table) => $table->dropColumn('trained_count'));
        Schema::table('stats', fn (Blueprint $table) => $table->dropColumn(['source', 'source_note', 'verified_at', 'sort_order']));
    }
};
