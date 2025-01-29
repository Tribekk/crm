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
        Schema::dropIfExists('commissions');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id')->unique()->comment('Заявка для которой рассчитана комиссия');
            $table->float('final_commission')->nullable()->comment('Комиссия БГ');
            $table->float('basic_commission')->default(0)->comment('Комиссия по тарифу');
            $table->float('reward_value')->default(0)->comment('КВ агента в рублях от комиссии по тарифу');
            $table->float('final_reward')->nullable()->comment('Итоговое КВ агента в рублях');
            $table->float('tariff_value')->nullable()->comment('Значение тарифа из таблицы тарифов (рубли либо проценты) на момент расчета');
            $table->string('tariff_type', 15)->nullable()->comment('Тип тарифа');
            $table->float('reward_percent')->default(0)->comment('КВ агента в процентах. Синхронизируется с agent_request_rewards.bg_reward_percent из assist24');
            $table->float('final_reward_percent')->nullable()->comment('КВ % агента от итоговой суммы');
            $table->float('bank_commission')->default(0)->comment('Нетто банка (комиссия без учета скидки)');
            $table->string('bank')->nullable()->comment('Банк');
            $table->timestamps();
        });
    }
};
