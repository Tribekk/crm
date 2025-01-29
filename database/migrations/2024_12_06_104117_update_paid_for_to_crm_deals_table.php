<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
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
