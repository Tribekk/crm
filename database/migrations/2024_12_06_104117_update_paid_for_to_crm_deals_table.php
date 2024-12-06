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
        DB::update("UPDATE crm_deals SET paid_for = NULL WHERE state != 'PAID'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
