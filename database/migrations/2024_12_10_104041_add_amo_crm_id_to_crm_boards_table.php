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
            $table->integer('amo_crm_id')->nullable()->comment('ИД воронки в АМО СРМ');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_boards', function (Blueprint $table) {
            $table->dropColumn('amo_crm_id');
        });
    }
};
