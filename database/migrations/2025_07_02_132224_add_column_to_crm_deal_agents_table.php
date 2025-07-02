<?php

use App\Modules\Crm\Models\CrmDealAgent;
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
            $table->uuid( 'entity_id')->nullable()->comment('ИД организации агента');
            $table->foreign('entity_id')->references('id')->on('entities');
        });
        $dealAgents = CrmDealAgent::all();
        /** @var CrmDealAgent $agent */
        foreach ($dealAgents as $agent) {
            if ($agent->agent->entities->isEmpty()) {
                continue;
            }
            $agent->entity_id = $agent->agent->entities->first()->id;
            $agent->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_agents', function (Blueprint $table) {
            $table->dropColumn('entity_id');
        });
    }
};
