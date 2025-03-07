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
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->renameColumn('created_at', 'created_at_tmp');
        });
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->timestamps();
        });
        DB::update('UPDATE crm_comments SET created_at = created_at_tmp');
        DB::update('UPDATE crm_comments SET updated_at = created_at_tmp');
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->dropColumn('created_at_tmp');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->timestamp('created_at_new')->default(DB::raw('NOW()'));
        });
        DB::update('UPDATE crm_comments SET created_at_new = created_at');
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->dropColumn('created_at');
            $table->dropColumn('updated_at');
        });
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->renameColumn('created_at_new', 'created_at');
        });
    }
};
