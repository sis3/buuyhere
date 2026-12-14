<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('legal_page_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_page_id')->constrained()->onDelete('cascade');
            $table->integer('version');
            $table->string('title');
            $table->longText('content');
            $table->text('summary')->nullable();
            $table->foreignId('modified_by')->constrained('users');
            $table->text('change_note')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('legal_page_histories');
    }
};
