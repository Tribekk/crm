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
        Schema::create('crm_states', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name')->comment('Статус');
            $table->unique(['name']);
            $table->uuid('board_id')->comment('Доска');
            $table->foreign('board_id')->references('id')->on('crm_boards');
            $table->string('title')->comment('Наименование');
            $table->string('color')->default('blue')->comment('Цвет статуса');
            $table->integer('priority')->default(0)->comment('Приоритет');
            $table->index(['name', 'board_id', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_states');
    }
};
