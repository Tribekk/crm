<?php

use App\Models\Entity\EntityAccountant;
use App\Models\Entity\EntityPerson;
use Illuminate\Database\Migrations\Migration;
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
            if ($director->person->type->getValue() !== 'accountant') {
                continue;
            }
            EntityAccountant::create([
                'id' => Uuid::uuid7()->toString(),
                'entity_id' => $director->entity_id,
                'person_id' => $director->person_id,
                'position' => $director->person->position ?? null,
            ]);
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
