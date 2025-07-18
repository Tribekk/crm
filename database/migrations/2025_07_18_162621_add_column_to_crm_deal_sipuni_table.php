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
        Schema::table('crm_deal_sipuni', function (Blueprint $table) {
            $table->uuid('from_id')->nullable()->comment('Кто звонил, ИД пользователя');
            $table->foreign('from_id')->references('id')->on('users');
            $table->uuid('to_id')->nullable()->comment('Кому звонили, ИД пользователя');
            $table->foreign('to_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_sipuni', function (Blueprint $table) {
            $table->dropColumn('from_id');
            $table->dropColumn('to_id');
        });
    }
};
