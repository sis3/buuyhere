<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Permet de commander sans compte et corrige la clé étrangère de orders.customer_id.
 *
 * Avant : orders.customer_id (NOT NULL) référençait users(id) alors que les
 *         clients sont dans la table customers -> aucune commande possible.
 * Après : customer_id est optionnel (commande invité) et référence customers(id).
 *         Les coordonnées du client sont copiées sur la commande elle-même.
 */
return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        // 1) Retirer l'ancienne clé étrangère (customer_id -> users)
        $fkNames = collect(Schema::getForeignKeys('orders'))
            ->filter(fn ($fk) => in_array('customer_id', $fk['columns'], true))
            ->pluck('name')
            ->filter()
            ->all();

        if (! empty($fkNames) || $driver === 'sqlite') {
            Schema::table('orders', function (Blueprint $table) use ($driver, $fkNames) {
                if ($driver === 'sqlite') {
                    // SQLite : suppression par colonnes (reconstruction de la table)
                    $table->dropForeign(['customer_id']);
                } else {
                    foreach ($fkNames as $name) {
                        $table->dropForeign($name);
                    }
                }
            });
        }

        // 2) customer_id optionnel + coordonnées copiées sur la commande
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->nullable();
            }
            if (! Schema::hasColumn('orders', 'customer_email')) {
                $table->string('customer_email')->nullable();
            }
            if (! Schema::hasColumn('orders', 'customer_phone')) {
                $table->string('customer_phone', 40)->nullable();
            }
            if (! Schema::hasColumn('orders', 'delivery_address')) {
                $table->text('delivery_address')->nullable();
            }
            if (! Schema::hasColumn('orders', 'delivery_city')) {
                $table->string('delivery_city')->nullable();
            }
        });

        // 3) Reprise des commandes existantes
        //    - customer_id qui correspond à un client : on copie ses coordonnées
        //    - customer_id orphelin (ancien lien vers users) : on le vide
        $orphans = DB::table('orders')
            ->whereNotNull('customer_id')
            ->whereNotIn('customer_id', DB::table('customers')->select('id'))
            ->get(['id', 'customer_id']);

        foreach ($orphans as $order) {
            $user = DB::table('users')->where('id', $order->customer_id)->first();
            DB::table('orders')->where('id', $order->id)->update([
                'customer_id' => null,
                'customer_name' => $user->name ?? 'Client',
                'customer_email' => $user->email ?? null,
            ]);
        }

        DB::table('orders')
            ->join('customers', 'customers.id', '=', 'orders.customer_id')
            ->select('orders.id', 'customers.name', 'customers.email', 'customers.phone', 'customers.address', 'customers.city')
            ->orderBy('orders.id')
            ->each(function ($row) {
                DB::table('orders')->where('id', $row->id)->update([
                    'customer_name' => $row->name,
                    'customer_email' => $row->email,
                    'customer_phone' => $row->phone,
                    'delivery_address' => $row->address,
                    'delivery_city' => $row->city,
                ]);
            });

        // 4) Nouvelle clé étrangère vers customers (la commande survit à la suppression du client)
        Schema::table('orders', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        $fkNames = collect(Schema::getForeignKeys('orders'))
            ->filter(fn ($fk) => in_array('customer_id', $fk['columns'], true))
            ->pluck('name')->filter()->all();

        Schema::table('orders', function (Blueprint $table) use ($driver, $fkNames) {
            if ($driver === 'sqlite') {
                $table->dropForeign(['customer_id']);
            } else {
                foreach ($fkNames as $name) {
                    $table->dropForeign($name);
                }
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'customer_email', 'customer_phone', 'delivery_address', 'delivery_city']);
        });
    }
};
