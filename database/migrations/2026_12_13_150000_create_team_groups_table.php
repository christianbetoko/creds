<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            ['direction', 'Direction du CREDS', 'Directeur du Centre, Directeur des programmes et Secrétariat permanent.'],
            ['conseil_scientifique', 'Conseil scientifique', 'Orientation, conseil et évaluation scientifique stratégique.'],
            ['comite_scientifique', 'Comité scientifique', 'Coordination et programmation scientifique.'],
            ['chercheur', 'Chercheurs', 'Profils scientifiques, domaines d’expertise et programmes.'],
            ['personnel', 'Personnel technique et administratif', 'Les fonctions support indispensables au fonctionnement du centre.'],
        ];

        foreach ($defaults as $i => [$slug, $name, $description]) {
            DB::table('team_groups')->insert([
                'slug' => $slug, 'name' => $name, 'description' => $description,
                'sort_order' => $i + 1, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('team_groups');
    }
};
