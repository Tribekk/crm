<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_leader')->default(false)->comment('Является РОП');
            $table->float('balance')->default(0)->comment('Начальный баланс сотрудника (при переносе)');
        });
        DB::update("UPDATE users SET is_leader = true WHERE id IN (SELECT leader_user_id FROM departments)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_leader');
            $table->dropColumn('balance');
        });
    }
};
