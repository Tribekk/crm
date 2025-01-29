<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('anketa_fields_caches');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('anketa_fields_caches', function (Blueprint $table) {
            $table->id();
            $table->uuid('bid_id');
            $table->json('fields');
            $table->timestamps();
        });
    }
};
