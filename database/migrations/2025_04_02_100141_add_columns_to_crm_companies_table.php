<?php

use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        ini_set('memory_limit', '1024M');
        Schema::table('crm_companies', function (Blueprint $table) {
            $table->string('source_type')->nullable()->comment('Источник');
            $table->string('source_channel')->nullable()->comment('Канал источника');
            $table->uuid('source_agent_id')->nullable()->comment('ИД агента');
            $table->foreign('source_agent_id')->references('id')->on('agents');
            $table->uuid('source_agent_contact_id')->nullable()->comment('ИД менеджера агента');
            $table->foreign('source_agent_contact_id')->references('id')->on('contacts');
        });
        $deals = CrmDeal::whereNotNull('source_type')->whereNotNull('company_id')->get();
        /** @var CrmDeal $deal */
        foreach ($deals as $deal) {
            $company = $deal->company;
            $company->source_type = $deal->source_type;
            if ($deal->source_type->value === 'AGENTS' && $deal->dealAgents->isNotEmpty()) {
                $company->source_agent_id = $deal->dealAgents->first()->agent_id;
            }
            $company->save();
        }
        $deals = CrmDeal::whereNotNull('source_channel')->whereNotNull('company_id')->get();
        /** @var CrmDeal $deal */
        foreach ($deals as $deal) {
            $company = $deal->company;
            $company->source_channel = $deal->source_channel;
            $company->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_companies', function (Blueprint $table) {
            $table->dropColumn('source_type');
            $table->dropColumn('source_channel');
            $table->dropColumn('source_agent_id');
            $table->dropColumn('source_agent_contact_id');
        });
    }
};
