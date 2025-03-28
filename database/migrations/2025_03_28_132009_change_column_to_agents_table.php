<?php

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
        Schema::table('agents', function (Blueprint $table) {
            $table->dropForeign(['entity_id']);
        });
        Schema::table('agents', function (Blueprint $table) {
            $table->string('type')->default('FL')->comment('Тип агента: ФЛ или Организация');
            $table->uuid('entity_id')->nullable()->change();
            $table->foreign('entity_id')->references('id')->on('entities')->nullOnDelete();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_site')->nullable();
        });
        $agents = Agent::get();
        /** @var Agent $agent */
        foreach ($agents as $agent) {
            if ($agent->entity->inn ?? null) {
                $agent->type = 'ORG';
                $agent->save();
                continue;
            }
            if ($agent->entity ?? null) {
                $agent->entity->delete();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('contact_phone');
            $table->dropColumn('contact_email');
            $table->dropColumn('contact_site');
        });
    }
};
