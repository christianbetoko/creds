<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Statistiques de fréquentation (cahier des charges, PAGE 41) : nombre de pages vues par jour et par page.
 * Aucune donnée personnelle (ni adresse IP, ni cookie) n'est enregistrée.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('path', 191);
            $table->unsignedInteger('views')->default(0);

            $table->unique(['date', 'path']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
