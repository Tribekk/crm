<?php

use App\Models\Entity\EntityDirector;
use App\Models\Entity\EntityPerson;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $directors = EntityPerson::get();
        /** @var EntityPerson $director */
        foreach ($directors as $director) {
            if (!$director->entity || !$director->person) {
                continue;
            }
            if ($director->person->type->getValue() !== 'DIRECTOR') {
                continue;
            }
            EntityDirector::create([
                'id' => Uuid::uuid7()->toString(),
                'entity_id' => $director->entity_id,
                'person_id' => $director->person_id,
                'position' => $director->person->position ?? null,
                'power_document' => $director->person->power_document ?? null,
            ]);
        }
        DB::update("UPDATE entity_directors SET power_document = NULL WHERE power_document = '{}'");
        DB::update("UPDATE entity_directors SET power_document = 'Устав' WHERE power_document = '{\"name\":\"Устав\"}'");
        DB::update("UPDATE entity_directors SET power_document = NULL WHERE power_document = ''");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
