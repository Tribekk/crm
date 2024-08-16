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
            $table->float('budget_company')->nullable()->comment('Бюджет на компанию');
            $table->float('budget_agent')->nullable()->comment('Бюджет на агента');
            $table->string('client_type')->nullable()->comment('Тип клиента');
            $table->float('exec_sum')->nullable()->comment('Сумма БГ');
            $table->float('credit_sum')->nullable()->comment('Сумма кредита');
            $table->string('product_type')->nullable()->comment('Вид БГ/Тип продукта');
            $table->string('source_type')->nullable()->comment('Источник');
            $table->string('state')->comment('Статус');
            $table->string('refusal_reason')->nullable()->comment('Причина отказа');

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
