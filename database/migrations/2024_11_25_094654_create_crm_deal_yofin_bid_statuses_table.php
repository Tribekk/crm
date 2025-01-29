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
        Schema::create('crm_deal_yofin_bid_statuses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('crm_bid_id')->comment('ИД заявки');
            $table->foreign('crm_bid_id')->references('id')->on('crm_deal_yofin_bids')->cascadeOnDelete();
            $table->integer('bid_id')->comment('ИД заявки');
            $table->string('bank_slug')->comment('Банк');
            $table->integer('status')->comment('Статус заявки');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_yofin_bid_statuses');
    }
};
