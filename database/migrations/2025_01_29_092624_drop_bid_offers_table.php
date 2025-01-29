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
        Schema::dropIfExists('bid_offers');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('bid_offers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id')->comment('Заявка');
            $table->string('tariff_type')->comment('Тип тарифа');
            $table->float('tariff_value')->comment('Тариф');
            $table->float('bank_commission')->comment('Комиссия банка');
            $table->float('reward_percent')->comment('КВ агента');
            $table->float('reward_value')->comment('КВ агента в рублях');
            $table->float('final_commission')->comment('Комиссия по заявке');
            $table->boolean('is_selected')->default(false)->comment('Предложение выбрано клиентом/агентом');
            $table->float('desired_tariff_value')->nullable()->comment('Желаемый тариф');
            $table->float('desired_bank_commission')->nullable()->comment('Комиссия банка (желаемая)');
            $table->float('desired_reward_percent')->nullable()->comment('Желаемый КВ агента');
            $table->float('desired_reward_value')->nullable()->comment('КВ агента в рублях (желаемый)');
            $table->float('desired_final_commission')->nullable()->comment('Комиссия по заявке (желаемая)');
            $table->string('bank_id')->nullable()->comment('ИД банка из справочника');
            $table->string('desired_bank_id')->nullable()->comment('ИД желаемого банка из справочника');
            $table->timestamps();
        });
    }
};
