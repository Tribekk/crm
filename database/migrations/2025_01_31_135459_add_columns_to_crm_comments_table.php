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
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->uuid('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->uuid('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->integer('amo_crm_id')->nullable()->comment('ИД примечания в АМО СРМ');
            $table->dateTime('amo_crm_updated_at')->nullable()->comment('Дата обновления из АМО СРМ');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_comments', function (Blueprint $table) {
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
            $table->dropColumn('amo_crm_id');
            $table->dropColumn('amo_crm_updated_at');
        });
    }
};
