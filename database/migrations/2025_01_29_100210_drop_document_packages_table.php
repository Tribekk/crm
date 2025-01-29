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
        Schema::dropIfExists('document_packages');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('document_packages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->integer('contract_type')->nullable()->comment('Продукт');
            $table->string('type')->comment('Тип пакета');
            $table->string('name')->comment('Техническое наименование документа');
            $table->string('title')->comment('Наименование документа');
            $table->text('description')->nullable()->comment('Описание документа');
            $table->boolean('is_required')->default(false)->comment('Признак: документ обязателен');
            $table->string('template')->nullable()->comment('Шаблон для генерации документа');
            $table->json('conditions_read')->nullable()->comment('Правила для разрешения видеть документ');
            $table->json('conditions_write')->nullable()->comment('Правила для разрешения изменять документ');
            $table->json('conditions_sign')->nullable()->comment('Правила для разрешения подписывать документ');
            $table->integer('sort')->default(0)->comment('Сортировка');
            $table->boolean('is_individual')->default(false)->comment('Признак: документ запрошен вручную');
            $table->timestamps();
        });
    }
};
