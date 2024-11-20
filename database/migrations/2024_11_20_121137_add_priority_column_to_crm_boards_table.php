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
        Schema::table('crm_boards', function (Blueprint $table) {
            $table->integer('priority')->default(0)->comment('Приоритет');
        });
        DB::update("UPDATE crm_boards SET priority = 0 WHERE type = 'ACTIVE_CLIENTS'");
        DB::update("UPDATE crm_boards SET priority = 1 WHERE type = 'INACTIVE_CLIENTS'");
        DB::update("UPDATE crm_boards SET priority = 2 WHERE type = 'LEADS'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_boards', function (Blueprint $table) {
            $table->dropColumn('priority');
        });
    }
};
