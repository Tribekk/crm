<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Builder;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Builder::$defaultMorphKeyType = 'uuid';

        Schema::create('contacts', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->morphs('contactable');
            $table->string('fio')->nullable()->comment('ФИО контактного лица');
            $table->json('phones')->default('[]')->comment('Набор контактных телефонов');
            $table->json('emails')->default('[]')->comment('Набор контактных почтовых адресов');
            $table->string('position')->nullable()->comment('Должность');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
