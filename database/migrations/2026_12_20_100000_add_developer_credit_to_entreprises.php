<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Permet au CREDS d'afficher ou masquer, depuis l'admin,
 * la mention « Développé par » dans le pied de page.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('entreprises', 'show_developer_credit')) {
            Schema::table('entreprises', function (Blueprint $table) {
                $table->boolean('show_developer_credit')->default(true)->after('is_maintenance');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('entreprises', 'show_developer_credit')) {
            Schema::table('entreprises', function (Blueprint $table) {
                $table->dropColumn('show_developer_credit');
            });
        }
    }
};
