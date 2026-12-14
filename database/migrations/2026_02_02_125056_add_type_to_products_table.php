<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('type')->nullable()->after('description');
            $table->decimal('compare_at_price', 10, 2)->nullable()->after('price');
            $table->string('sku')->nullable()->after('type');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['type', 'compare_at_price', 'sku']);
        });
    }
};
