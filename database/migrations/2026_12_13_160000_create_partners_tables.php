<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partnership_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('acronym')->nullable();
            $table->string('category');
            $table->string('partnership_type')->nullable();
            $table->string('country')->nullable();
            $table->text('description')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->boolean('logo_authorized')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
        });

        $now = now();
        $categories = [
            ['universites', 'Universités'],
            ['centres', 'Centres de recherche'],
            ['institutions', 'Institutions (ministères, collectivités territoriales)'],
            ['ong', 'ONG'],
            ['bailleurs', 'Bailleurs de fonds et organisations internationales'],
            ['secteur-prive', 'Secteur privé'],
            ['reseaux', 'Réseaux scientifiques nationaux et internationaux'],
        ];
        foreach ($categories as $i => [$slug, $name]) {
            DB::table('partner_categories')->insert([
                'slug' => $slug, 'name' => $name, 'sort_order' => $i + 1, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $types = [
            ['recherche_collaborative', 'Recherche collaborative'],
            ['technique', 'Partenariat technique'],
            ['financier', 'Partenariat financier'],
            ['expertise', 'Prestations d’expertise'],
        ];
        foreach ($types as $i => [$slug, $name]) {
            DB::table('partnership_types')->insert([
                'slug' => $slug, 'name' => $name, 'sort_order' => $i + 1, 'is_active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partners');
        Schema::dropIfExists('partnership_types');
        Schema::dropIfExists('partner_categories');
    }
};
