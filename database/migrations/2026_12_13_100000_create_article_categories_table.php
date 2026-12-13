<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $defaults = [
        'recherche' => 'Actualités de recherche',
        'publication' => 'Nouvelles publications',
        'formation' => 'Formations',
        'partenariat' => 'Partenariats',
        'distinction' => 'Distinctions',
        'conference' => 'Conférences',
        'interview' => 'Interviews',
        'communique' => 'Communiqués',
        'video' => 'Vidéos',
        'podcast' => 'Podcasts',
        'photo' => 'Photothèque',
    ];

    public function up(): void
    {
        Schema::create('article_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $order = 0;
        foreach ($this->defaults as $slug => $name) {
            DB::table('article_categories')->insert([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => ++$order,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->foreignId('article_category_id')->nullable()->after('slug')
                ->constrained('article_categories')->nullOnDelete();
        });

        $ids = DB::table('article_categories')->pluck('id', 'slug');
        foreach ($ids as $slug => $id) {
            DB::table('articles')->where('category', $slug)->update(['article_category_id' => $id]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('category')->default('recherche')->after('slug');
        });

        $slugs = DB::table('article_categories')->pluck('slug', 'id');
        foreach ($slugs as $id => $slug) {
            DB::table('articles')->where('article_category_id', $id)->update(['category' => $slug]);
        }

        Schema::table('articles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('article_category_id');
        });

        Schema::dropIfExists('article_categories');
    }
};
