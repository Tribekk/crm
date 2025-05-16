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
        Schema::table('crm_deal_agents', function (Blueprint $table) {
            $table->dropForeign('crm_deal_agents_agent_id_foreign');
            $table->foreign('agent_id')->references('id')->on('agents')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_agents', function (Blueprint $table) {
            $table->dropForeign('crm_deal_agents_agent_id_foreign');
            $table->foreign('agent_id')->references('id')->on('agents');
        });
    }
};
