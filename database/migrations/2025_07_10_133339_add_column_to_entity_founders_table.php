<?php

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
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->uuid('founderable_id')->nullable()->comment('ФЛ или компания');
            $table->string('founderable_type')->nullable()->comment('ФЛ или компания');
            $table->index(['founderable_id', 'founderable_type']);
        });
        DB::update("UPDATE entity_founders SET founderable_id = person_id, founderable_type = ?", [
            Person::class
        ]);
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->dropColumn('person_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->uuid('person_id');
            $table->foreign('person_id')->references('id')->on('persons');
        });
        DB::update("UPDATE entity_founders SET person_id = founderable_id");
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->dropColumn('founderable_id');
            $table->dropColumn('founderable_type');
        });
    }
};
