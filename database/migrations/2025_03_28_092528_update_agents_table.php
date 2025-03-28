<?php

use App\Helper\FormatterHelper;
use App\Models\Agent;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $agents = Agent::whereNull('last_name')->get();
        /** @var Agent $agent */
        foreach ($agents as $agent) {
            $fio = $agent->entity->short_name;
            $partials = FormatterHelper::getFioClient($fio);
            if (!empty($partials['lastName'])) {
                $agent->last_name = $partials['lastName'];
            }
            if (!empty($partials['firstName'])) {
                $agent->first_name = $partials['firstName'];
            }
            if (!empty($partials['middleName'])) {
                $agent->middle_name = $partials['middleName'];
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
