<?php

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
        Schema::table('persons', function (Blueprint $table) {
            $table->string('address')->nullable()->comment('Адрес прописки')->change();
            $table->string('birth_place')->nullable()->comment('Место рождения')->change();
            $table->dropColumn('position');
            $table->dropColumn('real_address');
            $table->dropColumn('power_document');
            $table->dropColumn('type');
        });
        DB::update("UPDATE persons SET address = NULL WHERE address = '{}'");
        DB::update("UPDATE persons SET birth_place = NULL WHERE address = '{}'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->string('position')->nullable()->comment('Должность');
            $table->string('power_document')->comment('Документ, подтверждающий полномочия')->nullable();
            $table->string('type')->default('FL');
            $table->json('real_address')->default('{}')->comment('Фактический адрес');
        });
    }
};
