<?php

use App\Enums\Commission\TariffTypeEnum;
use App\Models\Bids\BidOffer;
use App\Models\Bids\Commission;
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
        Schema::create('bid_offers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('bid_id')->comment('Заявка');
            $table->string('bank')->nullable()->comment('Банк');
            $table->string('tariff_type')->default(TariffTypeEnum::PPY)->comment('Тип тарифа');
            $table->float('tariff_value')->comment('Тариф');
            $table->float('bank_commission')->comment('Комиссия банка');
            $table->float('reward_percent')->comment('КВ агента');
            $table->float('reward_value')->comment('КВ агента в рублях');
            $table->float('final_commission')->comment('Комиссия по заявке');
            $table->boolean('is_selected')->default(false)->comment('Предложение выбрано клиентом/агентом');
            $table->timestamps();
        });
        $commissions = Commission::get();
        /** @var Commission $commission */
        foreach ($commissions as $commission) {
            if (empty($commission->tariff_value) || empty($commission->tariff_type)) {
                continue;
            }
            BidOffer::create([
                'bid_id' => $commission->bid_id,
                'bank' => $commission->bank,
                'tariff_type' => $commission->tariff_type,
                'tariff_value' => $commission->tariff_value,
                'bank_commission' => $commission->bank_commission,
                'reward_percent' => $commission->reward_percent,
                'reward_value' => $commission->reward_value,
                'final_commission' => $commission->final_commission,
                'is_selected' => true,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bid_offers');
    }
};
