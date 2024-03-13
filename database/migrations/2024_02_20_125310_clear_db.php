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
//        DB::delete("DELETE FROM activity_log");
//        DB::delete("DELETE FROM acts");
//        DB::delete("DELETE FROM address");
//        DB::delete("DELETE FROM anketa_fields_caches");
//        DB::delete("DELETE FROM bid_documents");
//        DB::delete("DELETE FROM bid_logs");
//        DB::delete("DELETE FROM bid_messages");
//        DB::delete("DELETE FROM bid_offers");
//        DB::delete("DELETE FROM commissions");
//        DB::delete("DELETE FROM deliveries");
//        DB::delete("DELETE FROM document_files");
//        DB::delete("DELETE FROM entity_licenses");
//        DB::delete("DELETE FROM entity_people");
//        DB::delete("DELETE FROM extended_bids");
//        DB::delete("DELETE FROM failed_jobs");
//        DB::delete("DELETE FROM favorite_bids");
//        DB::delete("DELETE FROM financial_datas");
//        DB::delete("DELETE FROM mail_sends");
//        DB::delete("DELETE FROM model_notes");
//        DB::delete("DELETE FROM news");
//        DB::delete("DELETE FROM notifications");
//        DB::delete("DELETE FROM password_reset_tokens");
//        DB::delete("DELETE FROM people");
//        DB::delete("DELETE FROM shareholders");
//        DB::delete("DELETE FROM bids");
//        DB::delete("DELETE FROM entities");
//        DB::delete("DELETE FROM users WHERE id IN (SELECT user_id FROM agent_users)");
//        DB::delete("DELETE FROM users WHERE id IN (SELECT user_id FROM entity_users)");
//        DB::delete("DELETE FROM agent_users");
//        DB::delete("DELETE FROM entity_users");
//        DB::delete("DELETE FROM users WHERE type = 'agent'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
