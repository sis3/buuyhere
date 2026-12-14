<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * buyhere : ajoute la marque du produit (ex : Samsung, JBL).
 * Le modèle Product la prévoyait déjà dans $fillable, mais la colonne n'existait pas.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'vendor')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('vendor', 120)->nullable()->after('type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'vendor')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('vendor');
            });
        }
    }
};
