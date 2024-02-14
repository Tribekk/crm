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
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->dropColumn('parent_offer_id');
            $table->string('desired_bank')->nullable()->comment('Желаемый банк');
            $table->float('desired_tariff_value')->nullable()->comment('Желаемый тариф');
            $table->float('desired_bank_commission')->nullable()->comment('Комиссия банка (желаемая)');
            $table->float('desired_reward_percent')->nullable()->comment('Желаемый КВ агента');
            $table->float('desired_reward_value')->nullable()->comment('КВ агента в рублях (желаемый)');
            $table->float('desired_final_commission')->nullable()->comment('Комиссия по заявке (желаемая)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bid_offers', function (Blueprint $table) {
            $table->uuid('parent_offer_id')->nullable()->comment('Предложение-родитель для "желаемых" предложений');
            $table->dropColumn('desired_bank');
            $table->dropColumn('desired_tariff_value');
            $table->dropColumn('desired_bank_commission');
            $table->dropColumn('desired_reward_percent');
            $table->dropColumn('desired_reward_value');
            $table->dropColumn('desired_final_commission');
        });
    }
};
