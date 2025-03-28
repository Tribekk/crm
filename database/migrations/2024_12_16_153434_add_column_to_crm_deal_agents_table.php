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
        Schema::table('crm_deal_agents', function (Blueprint $table) {
            $table->uuid('deal_id')->comment('ИД сделки');
            $table->foreign('deal_id')->references('id')->on('crm_deals');
            $table->uuid( 'agent_id')->comment('ИД агента');
            $table->foreign('agent_id')->references('id')->on('users');
            $table->float('commission')->nullable()->comment('Комиссионное вознаграждение');
            $table->string('payment_status')->nullable()->comment('Статус оплаты');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_agents', function (Blueprint $table) {
            $table->dropColumn('deal_id');
            $table->dropColumn('agent_id');
            $table->dropColumn('commission');
            $table->dropColumn('payment_status');
        });
    }
};
