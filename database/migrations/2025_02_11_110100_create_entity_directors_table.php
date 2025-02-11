<?php

use App\Models\Entity\EntityDirector;
use App\Models\Entity\EntityPerson;
use App\Models\Person;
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
        Schema::create('entity_directors', function (Blueprint $table) {
            $table->uuid('id');
            $table->timestamps();
            $table->uuid('entity_id');
            $table->foreign('entity_id')->references('id')->on('entities');
            $table->uuid('person_id');
            $table->foreign('person_id')->references('id')->on('persons');
            $table->string('position')->nullable()->comment('Должность');
            $table->string('power_document')->nullable()->comment('Документ, подтверждающий полномочия');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entity_directors');
    }
};
