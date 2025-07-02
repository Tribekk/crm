<?php

use App\Models\Agent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Ramsey\Uuid\Uuid;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agent_entities', function (Blueprint $table) {
            $table->uuid('id');
            $table->uuid('agent_id')->unique();
            $table->foreign('agent_id')->references('id')->on('agents');
            $table->uuid('entity_id')->unique();
            $table->foreign('entity_id')->references('id')->on('entities');
        });
        $agents = Agent::whereNotNull('entity_id')->get();
        foreach ($agents as $agent) {
            DB::insert('INSERT INTO agent_entities (id, agent_id, entity_id) VALUES(?, ?, ?)', [
                Uuid::uuid7()->toString(),
                $agent->id,
                $agent->entity_id
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agent_entities');
    }
};
