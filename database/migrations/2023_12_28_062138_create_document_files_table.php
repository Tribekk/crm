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
        Schema::create('document_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('fileable_type');
            $table->uuid('fileable_id');
            $table->string('hash')->comment('Хэш файла');
            $table->string('path')->comment('Расположение файла');
            $table->string('name')->comment('Наименование файла');
            $table->string('title')->nullable()->comment('Заголовок файла');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_files');
    }
};
