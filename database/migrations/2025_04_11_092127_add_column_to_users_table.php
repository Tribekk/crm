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
        Schema::table('users', function (Blueprint $table) {
            $table->jsonb('sipuni_channels')->nullable()->comment('Каналы SIPUNI');
            $table->dropColumn('sipuni_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('sipuni_number')->nullable()->comment('Номер сотрудника в SIPUNI');
            $table->dropColumn('sipuni_channels');
        });
    }
};
