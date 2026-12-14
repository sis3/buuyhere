<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Si la table n'existe pas, la créer
        if (!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained()->onDelete('cascade');
                $table->enum('type', ['shipping', 'billing'])->default('shipping');
                $table->string('first_name');
                $table->string('last_name');
                $table->string('company')->nullable();
                $table->string('address_line_1');
                $table->string('address_line_2')->nullable();
                $table->string('city');
                $table->string('state');
                $table->string('postal_code');
                $table->string('country')->default('Malaysia');
                $table->string('phone');
                $table->string('email')->nullable();
                $table->boolean('is_default')->default(false);
                $table->timestamps();

                $table->index(['customer_id', 'type']);
                $table->index(['customer_id', 'is_default']);
            });

            return;
        }

        // La table existe, vérifier les colonnes avec SQL simple
        $columns = DB::select('SHOW COLUMNS FROM addresses');
        $existingColumns = array_column($columns, 'Field');

        // Ajouter customer_id s'il manque
        if (!in_array('customer_id', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN customer_id BIGINT UNSIGNED NULL AFTER id');

            // Mettre à jour les valeurs NULL si nécessaire
            DB::statement('UPDATE addresses SET customer_id = 1 WHERE customer_id IS NULL');

            // Rendre non nullable
            DB::statement('ALTER TABLE addresses MODIFY COLUMN customer_id BIGINT UNSIGNED NOT NULL');
        }

        // Ajouter type s'il manque
        if (!in_array('type', $existingColumns)) {
            DB::statement("ALTER TABLE addresses ADD COLUMN type ENUM('shipping', 'billing') NOT NULL DEFAULT 'shipping' AFTER customer_id");
        }

        // Ajouter first_name s'il manque
        if (!in_array('first_name', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN first_name VARCHAR(255) NOT NULL AFTER type');
        }

        // Ajouter last_name s'il manque
        if (!in_array('last_name', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN last_name VARCHAR(255) NOT NULL AFTER first_name');
        }

        // Ajouter company s'il manque
        if (!in_array('company', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN company VARCHAR(255) NULL AFTER last_name');
        }

        // Ajouter address_line_1 s'il manque
        if (!in_array('address_line_1', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN address_line_1 VARCHAR(255) NOT NULL AFTER company');
        }

        // Ajouter address_line_2 s'il manque
        if (!in_array('address_line_2', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN address_line_2 VARCHAR(255) NULL AFTER address_line_1');
        }

        // Ajouter city s'il manque
        if (!in_array('city', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN city VARCHAR(255) NOT NULL AFTER address_line_2');
        }

        // Ajouter state s'il manque
        if (!in_array('state', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN state VARCHAR(255) NOT NULL AFTER city');
        }

        // Ajouter postal_code s'il manque
        if (!in_array('postal_code', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN postal_code VARCHAR(255) NOT NULL AFTER state');
        }

        // Ajouter country s'il manque
        if (!in_array('country', $existingColumns)) {
            DB::statement("ALTER TABLE addresses ADD COLUMN country VARCHAR(255) NOT NULL DEFAULT 'Malaysia' AFTER postal_code");
        }

        // Ajouter phone s'il manque
        if (!in_array('phone', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN phone VARCHAR(255) NOT NULL AFTER country');
        }

        // Ajouter email s'il manque
        if (!in_array('email', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN email VARCHAR(255) NULL AFTER phone');
        }

        // Ajouter is_default s'il manque
        if (!in_array('is_default', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN is_default TINYINT(1) NOT NULL DEFAULT 0 AFTER email');
        }

        // Ajouter created_at s'il manque
        if (!in_array('created_at', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP');
        }

        // Ajouter updated_at s'il manque
        if (!in_array('updated_at', $existingColumns)) {
            DB::statement('ALTER TABLE addresses ADD COLUMN updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');
        }

        // Ajouter la contrainte foreign key si elle n'existe pas
        $constraints = DB::select("
            SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'addresses'
            AND COLUMN_NAME = 'customer_id'
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");

        if (empty($constraints)) {
            DB::statement('ALTER TABLE addresses ADD CONSTRAINT addresses_customer_id_foreign FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE');
        }

        // Ajouter les index si nécessaire
        $indexes = DB::select("SHOW INDEX FROM addresses");
        $existingIndexes = array_column($indexes, 'Key_name');

        if (!in_array('addresses_customer_id_type_index', $existingIndexes)) {
            DB::statement('CREATE INDEX addresses_customer_id_type_index ON addresses(customer_id, type)');
        }

        if (!in_array('addresses_customer_id_is_default_index', $existingIndexes)) {
            DB::statement('CREATE INDEX addresses_customer_id_is_default_index ON addresses(customer_id, is_default)');
        }
    }

    public function down(): void
    {
        // Pour rollback, supprimer les colonnes ajoutées
        $columns = DB::select('SHOW COLUMNS FROM addresses');
        $existingColumns = array_column($columns, 'Field');

        $columnsToRemove = [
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
            'created_at',
            'updated_at',
        ];

        foreach ($columnsToRemove as $column) {
            if (in_array($column, $existingColumns)) {
                DB::statement("ALTER TABLE addresses DROP COLUMN IF EXISTS {$column}");
            }
        }

        // Supprimer la table si elle est vide
        $count = DB::selectOne('SELECT COUNT(*) as count FROM addresses');
        if ($count->count == 0) {
            Schema::dropIfExists('addresses');
        }
    }
};
