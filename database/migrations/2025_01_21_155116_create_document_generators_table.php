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
        Schema::create('document_generators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('document_id')->comment('Документ');
            $table->string('title')->comment('Наименование генератора');
            $table->string('generator')->comment('Класс-генератор документа');
            $table->string('extension')->comment('Расширение');
            $table->string('template')->nullable()->comment('Пусть к шаблону');
            $table->foreign('document_id')->references('id')->on('documents');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_generators');
    }
};
