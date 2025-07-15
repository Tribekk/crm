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
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->string('type')->default('PERSON')->comment('Тип учредителя');
        });
        DB::update("UPDATE entity_founders SET type = 'COMPANY' WHERE founderable_type = 'App\Models\Entity\Entity'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entity_founders', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
