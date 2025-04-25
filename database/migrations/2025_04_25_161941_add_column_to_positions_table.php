<?php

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
        Schema::table('positions', function (Blueprint $table) {
            $table->boolean('is_analyst_bo')->default(false)->comment('Признак: аналитик БО');
            $table->boolean('is_curator_bo')->default(false)->comment('Признак: куратор БО');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('positions', function (Blueprint $table) {
            $table->dropColumn('is_analyst_bo');
            $table->dropColumn('is_curator_bo');
        });
    }
};
