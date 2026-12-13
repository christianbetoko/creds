<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publication_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-article-line');
            $table->string('page')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('authors')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->date('published_at')->nullable();
            $table->text('abstract')->nullable();
            $table->string('keywords')->nullable();
            $table->string('source')->nullable();
            $table->string('programme')->nullable();
            $table->string('doi')->nullable();
            $table->string('identifier')->nullable();
            $table->string('file')->nullable();
            $table->string('url')->nullable();
            $table->string('cover')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('downloads')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'year']);
        });

        Schema::create('opportunity_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-briefcase-line');
            $table->string('page')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('organisation')->nullable();
            $table->string('location')->nullable();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->text('eligibility')->nullable();
            $table->text('how_to_apply')->nullable();
            $table->date('deadline')->nullable();
            $table->string('apply_url')->nullable();
            $table->string('apply_email')->nullable();
            $table->string('file')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'deadline']);
        });

        $pubs = [
            ['articles', 'Article scientifique', 'ri-article-line'],
            ['ouvrages', 'Ouvrage', 'ri-book-2-line'],
            ['revue', 'Numéro de la revue', 'ri-newspaper-line'],
            ['actes', 'Actes de congrès', 'ri-presentation-line'],
            ['rapports', 'Rapport', 'ri-file-chart-line'],
            ['working-papers', 'Working paper', 'ri-draft-line'],
            ['policy-briefs', 'Policy brief', 'ri-government-line'],
        ];

        foreach ($pubs as $i => [$slug, $name, $icon]) {
            DB::table('publication_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'page' => $slug,
                'sort_order' => $i, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $opps = [
            ['bourses', 'Bourse', 'ri-award-line'],
            ['stages', 'Stage', 'ri-user-star-line'],
            ['fellowships', 'Fellowship', 'ri-medal-line'],
            ['appels-projets', 'Appel à projets', 'ri-lightbulb-flash-line'],
            ['appels-communications', 'Appel à communications', 'ri-megaphone-line'],
            ['carrieres', 'Poste / recrutement', 'ri-briefcase-4-line'],
        ];

        foreach ($opps as $i => [$slug, $name, $icon]) {
            DB::table('opportunity_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'page' => $slug,
                'sort_order' => $i, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('opportunity_types');
        Schema::dropIfExists('publications');
        Schema::dropIfExists('publication_types');
    }
};
