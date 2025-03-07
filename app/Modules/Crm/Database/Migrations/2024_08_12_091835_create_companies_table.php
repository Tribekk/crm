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
        Schema::create('crm_companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('entity_id');

            $table->string('inn');
            $table->string('ogrn');
            $table->json('comments')->default('[]');
            $table->json('warnings')->default('[]');
            $table->json('tags')->default('[]');

            $table->timestamps();

            $table->foreign('entity_id')->references('id')->on('entities');
            $table->unique(['inn', 'ogrn']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_companies');
    }
};
