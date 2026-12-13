<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-file-line');
            $table->string('section')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $types = [
            ['rapport_annuel', 'Rapport annuel', 'ri-file-chart-line', 'rapports-annuels'],
            ['rapport_scientifique', 'Rapport scientifique', 'ri-flask-line', null],
            ['guide', 'Guide', 'ri-book-open-line', 'documents'],
            ['policy_brief', 'Policy brief', 'ri-government-line', null],
            ['working_paper', 'Working paper', 'ri-article-line', null],
            ['support_formation', 'Support de formation', 'ri-slideshow-line', 'documents'],
            ['document_institutionnel', 'Document institutionnel', 'ri-bank-line', 'documents'],
            ['donnees', 'Données', 'ri-database-2-line', 'donnees'],
            ['indicateur', 'Indicateurs', 'ri-bar-chart-box-line', 'donnees'],
            ['carte', 'Cartographie', 'ri-map-2-line', 'donnees'],
        ];

        foreach ($types as $i => [$slug, $name, $icon, $section]) {
            DB::table('document_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'section' => $section,
                'sort_order' => $i, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('document_types');
    }
};
