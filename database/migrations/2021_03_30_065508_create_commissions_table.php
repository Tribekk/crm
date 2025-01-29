<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id')->unique()->comment('Заявка для которой рассчитана комиссия');

            $table->float('final_commission')->nullable()->comment('Комиссия БГ');
            $table->float('basic_commission')->default(0)->comment('Комиссия по тарифу');
            $table->float('reward_value')->default(0)->comment('КВ агента в рублях от комиссии по тарифу');
            $table->float('reward_excess')->default(0)->comment('КВ агента в рублях от превышения комиссии по тарифу');
            $table->float('final_reward')->nullable()->comment('Итоговое КВ агента в рублях');
            $table->float('tariff_value')->nullable()->comment('Значение тарифа из таблицы тарифов (рубли либо проценты) на момент расчета');
            $table->string('tariff_type', 15)->nullable()->comment('Тип тарифа');
            $table->float('discount')->default(0)->comment('Скидка на комиссию, %');
            $table->json('note')->nullable()->comment('Примечания к расчету');
            $table->float('reward_percent')->default(0)->comment('КВ агента в процентах. Синхронизируется с agent_request_rewards.bg_reward_percent из assist24');
            $table->float('final_reward_percent')->nullable()->comment('КВ % агента от итоговой суммы');
            $table->float('integration_final_reward_percent')->nullable()->comment('Итоговое КВ % агента с вычетом интегратора');
            $table->float('integration_desired_reward_value')->nullable()->comment('Итоговое КВ руб от комиссии банка агента с вычетом интегратора');
            $table->float('integration_final_reward')->nullable()->comment('Итоговое КВ руб агента с вычетом интегратора');
            $table->float('discount_sum')->nullable()->comment('Скидка на комиссию в рублях');
            $table->float('actual_bank_netto_percent')->default(0)->comment('Эффективная ставка банка');
            $table->float('actual_rate')->default(0)->comment('Факт. % годовых');
            $table->float('bank_commission')->default(0)->comment('Нетто банка (комиссия без учета скидки)');

            $table->jsonb('sub_rewards')->nullable()->comment('Расчеты по суб ставкам');
            $table->float('yorobot_reward')->nullable()->comment('Доход Yorobot в рублях');
            $table->float('yofin_profit')->nullable()->comment('Доход интегратора');
            $table->json('desired_discount_info')->default('{}')->comment('Данные по запрошенной агентом скидке');
            $table->float('yocoin_used', 8, 5)->default(0)->comment('Количество использованных монет yocoin');
            $table->float('effective_tariff_value')->default(0)->comment('Итоговый процент годовых банка с учетов скидок и повышающих коэффициентов');

            $table->float('yofin_discount')->default(0)->comment('Скидка за счет YoFin');
            $table->float('actual_bank_brutto_percent')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('commissions');
    }
}
