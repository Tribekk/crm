<?php

use App\Models\Entity\Entity;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->string('position')->nullable()->comment('Должность');
            $table->string('last_name')->nullable()->comment('Фамилия');
            $table->string('first_name')->nullable()->comment('Имя');
            $table->string('middle_name')->nullable()->comment('Отчество');
            $table->date('birth_date')->nullable()->comment('Дата рождения');
            $table->uuid('entity_id');
            $table->foreign('entity_id')->references('id')->on('entities');
            $table->softDeletes();
        });
        $agents = User::where('type', 'agent')->get();
        /** @var User $agent */
        foreach ($agents as $agent) {
            $entity = empty($agent->entity_id) ? null : Entity::find($agent->entity_id);
            if (empty($entity)) {
                $entity = new Entity();
            }
            $entity->short_name = $agent->fio;
            $entity->full_name = $agent->fio;
            $entity->contact_email = $agent->email;
            $entity->contact_phone = $agent->phone;
            $entity->save();
            DB::insert("INSERT INTO agents (id, last_name, first_name, middle_name, birth_date, entity_id) VALUES (:id, :lastName, :firstName, :middleName, :birthDate, :entityId)", [
                'id' => $agent->id,
                'lastName' => $agent->last_name,
                'firstName' => $agent->first_name,
                'middleName' => $agent->middle_name,
                'birthDate' => $agent->birth_date,
                'entityId' => $entity->id,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
