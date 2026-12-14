<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Si la table n'existe pas → on la crée
        if (!Schema::hasTable('addresses')) {

            Schema::create('addresses', function (Blueprint $table) {
                $table->id();

                $table->foreignId('customer_id')
                    ->nullable()
                    ->constrained('customers')
                    ->cascadeOnDelete();

                $table->enum('type', ['shipping','billing'])
                    ->default('shipping');

                $table->string('first_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('company')->nullable();
                $table->string('address_line_1')->nullable();
                $table->string('address_line_2')->nullable();
                $table->string('city')->nullable();
                $table->string('state')->nullable();
                $table->string('postal_code')->nullable();
                $table->string('country')->default('Mali');
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->boolean('is_default')->default(false);

                $table->timestamps();

                $table->index(['customer_id','type']);
                $table->index(['customer_id','is_default']);
            });

            return;
        }

        // Si la table existe → on ajoute seulement les colonnes manquantes
        Schema::table('addresses', function (Blueprint $table) {

            if (!Schema::hasColumn('addresses','customer_id')) {
                $table->foreignId('customer_id')
                    ->nullable()
                    ->constrained('customers')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('addresses','type')) {
                $table->enum('type',['shipping','billing'])->default('shipping');
            }

            if (!Schema::hasColumn('addresses','phone')) {
                $table->string('phone')->nullable();
            }

            if (!Schema::hasColumn('addresses','is_default')) {
                $table->boolean('is_default')->default(false);
            }

        });
    }

    public function down(): void
    {
        // Pour rollback, supprimer les colonnes ajoutées
        // Mais garder la table si elle existe
        Schema::table('addresses', function (Blueprint $table) {
            $columnsToDrop = [
                'customer_id',
                'type',
                'first_name',
                'last_name',
                'company',
                'address_line_1',
                'address_line_2',
                'city',
                'state',
                'postal_code',
                'country',
                'phone',
                'email',
                'is_default',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('addresses', $column)) {
                    // Supprimer d'abord la contrainte foreign key si elle existe
                    if ($column === 'customer_id') {
                        try {
                            $table->dropForeign(['customer_id']);
                        } catch (\Exception $e) {
                            // Ignorer si la contrainte n'existe pas
                        }
                    }

                    $table->dropColumn($column);
                }
            }
        });
    }
};
