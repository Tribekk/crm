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
        Schema::create('crm_deals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('company_id');
            $table->uuid('board_id');

            $table->string('title')->comment('Наименование сделки');
            $table->uuid('responsible_user_id')->comment('Ответственный');
            $table->uuid('creator_user_id')->comment('Пользователь, создавший сделку');
            $table->float('sum')->comment('Бюджет');
            $table->string('state')->comment('Статус');

            $table->foreign('company_id')->references('id')->on('crm_companies');
            $table->foreign('responsible_user_id')->references('id')->on('users');
            $table->foreign('creator_user_id')->references('id')->on('users');
            $table->foreign('board_id')->references('id')->on('crm_boards');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deals');
    }
};
