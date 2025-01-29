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
        Schema::table('commissions', function (Blueprint $table) {
            $table->dropColumn('reward_excess');
            $table->dropColumn('discount');
            $table->dropColumn('note');
            $table->dropColumn('integration_final_reward_percent');
            $table->dropColumn('integration_desired_reward_value');
            $table->dropColumn('integration_final_reward');
            $table->dropColumn('discount_sum');
            $table->dropColumn('actual_bank_netto_percent');
            $table->dropColumn('actual_rate');
            $table->dropColumn('sub_rewards');
            $table->dropColumn('yorobot_reward');
            $table->dropColumn('yofin_profit');
            $table->dropColumn('desired_discount_info');
            $table->dropColumn('yocoin_used');
            $table->dropColumn('effective_tariff_value');
            $table->dropColumn('yofin_discount');
            $table->dropColumn('actual_bank_brutto_percent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->float('reward_excess')->default(0)->comment('КВ агента в рублях от превышения комиссии по тарифу');
            $table->float('discount')->default(0)->comment('Скидка на комиссию, %');
            $table->json('note')->nullable()->comment('Примечания к расчету');
            $table->float('integration_final_reward_percent')->nullable()->comment('Итоговое КВ % агента с вычетом интегратора');
            $table->float('integration_desired_reward_value')->nullable()->comment('Итоговое КВ руб от комиссии банка агента с вычетом интегратора');
            $table->float('integration_final_reward')->nullable()->comment('Итоговое КВ руб агента с вычетом интегратора');
            $table->float('discount_sum')->nullable()->comment('Скидка на комиссию в рублях');
            $table->float('actual_bank_netto_percent')->default(0)->comment('Эффективная ставка банка');
            $table->float('actual_rate')->default(0)->comment('Факт. % годовых');
            $table->jsonb('sub_rewards')->nullable()->comment('Расчеты по суб ставкам');
            $table->float('yorobot_reward')->nullable()->comment('Доход Yorobot в рублях');
            $table->float('yofin_profit')->nullable()->comment('Доход интегратора');
            $table->json('desired_discount_info')->default('{}')->comment('Данные по запрошенной агентом скидке');
            $table->float('yocoin_used', 8, 5)->default(0)->comment('Количество использованных монет yocoin');
            $table->float('effective_tariff_value')->default(0)->comment('Итоговый процент годовых банка с учетов скидок и повышающих коэффициентов');
            $table->float('yofin_discount')->default(0)->comment('Скидка за счет YoFin');
            $table->float('actual_bank_brutto_percent')->nullable();
        });
    }
};
