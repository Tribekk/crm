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
        Schema::create('calculate_banks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('inn')->comment('ИНН');
            $table->string('ogrn')->comment('ОГРН');
            $table->string('full_name')->comment('Полное наименование');
            $table->string('short_name')->nullable()->comment('Краткое наименование');
            $table->float('rate')->nullable()->comment('Ставка по-умолчанию');
            $table->timestamps();

            $table->index(['id']);
            $table->index(['inn', 'ogrn']);
            $table->unique(['inn', 'ogrn']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculate_banks');
    }
};
