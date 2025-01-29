<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('issued_bank');
            $table->dropColumn('issued_portal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->string('issued_bank')->nullable()->comment('Банк выдачи');
            $table->string('issued_portal')->nullable()->comment('Портал выдачи');
        });
    }
};
