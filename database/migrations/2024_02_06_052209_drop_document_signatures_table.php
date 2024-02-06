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
        Schema::dropIfExists('document_signatures');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('document_signatures', function (Blueprint $table) {
            $table->id();

            $table->uuid('document_id');
            $table->uuid('user_id')->nullable();
            $table->json('certificate')->default('{}')->comment('Информация о сертификате в виде json');
            $table->enum('validation_status', ['VALID', 'NOT_VALID', 'NOT_CHECKED'])->default('NOT_CHECKED')->comment('Статус валидации подписи');
            $table->dateTime('validation_date')->nullable(true)->comment('Дата валидации');
            $table->string('user_type')->comment('[bank, entity, agent, sub_agent]');
            $table->string('thumbprint')->comment('Отпечаток сертификата');
            $table->string('path')->comment('Расположение подписанного файла');

            $table->timestamps();
        });
    }
};
