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
        Schema::table('departments', function (Blueprint $table) {
            $table->dropColumn('is_managers');
            $table->dropColumn('is_analysts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            $table->boolean('is_managers')->default(false)->comment('Признак: отдел менеджеров');
            $table->boolean('is_analysts')->default(false)->comment('Признак: аналитический отдел');
        });
    }
};
