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
        Schema::table('entity_directors', function (Blueprint $table) {
            $table->uuid('directorable_id')->nullable()->comment('ФЛ или компания');
            $table->string('directorable_type')->nullable()->comment('ФЛ или компания');
            $table->index(['directorable_id', 'directorable_type']);
        });
        DB::update("UPDATE entity_directors SET directorable_id = person_id, directorable_type = ?", [
            Person::class
        ]);
        Schema::table('entity_directors', function (Blueprint $table) {
            $table->dropColumn('person_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entity_directors', function (Blueprint $table) {
            $table->uuid('person_id');
            $table->foreign('person_id')->references('id')->on('persons');
        });
        DB::update("UPDATE entity_founders SET person_id = directorable_id");
        Schema::table('entity_directors', function (Blueprint $table) {
            $table->dropColumn('directorable_id');
            $table->dropColumn('directorable_type');
        });
    }
};
