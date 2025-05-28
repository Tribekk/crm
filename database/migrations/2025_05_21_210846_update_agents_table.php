<?php

use App\Enums\PartnerTypeEnum;
use App\Helper\Helper;
use App\Models\Agent;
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
        $agents = Agent::get();
        foreach ($agents as $agent) {
            if ($agent->type === PartnerTypeEnum::FL) {
                $agent->name = Helper::uniteFio($agent->first_name, $agent->last_name, $agent->middle_name);
            } else {
                $agent->name = $agent->entity->short_name
                    ?? $agent->entity->full_name
                    ?? Helper::uniteFio($agent->first_name, $agent->last_name, $agent->middle_name);
            }
            $agent->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
