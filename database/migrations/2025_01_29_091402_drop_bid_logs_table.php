<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('bid_logs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('bid_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('event')->nullable()->comment('Ключ события');
            $table->text('description')->comment('Описание события');

            $table->uuid('bid_id');
            $table->uuid('user_id')->nullable();

            $table->json('properties')->nullable()->comment('Измененные свойства');
            $table->index('event');
            $table->timestamps();
        });
    }
};
