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
        if (!Schema::hasColumn('crm_deal_mails', 'mail_id'))
        {
            Schema::table('crm_deal_mails', function (Blueprint $table) {
                $table->string('mail_id');
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_mails', function (Blueprint $table) {
            //
        });
    }
};
