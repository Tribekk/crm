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
        Schema::create('crm_deal_mail_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->uuid('crm_deal_mail_id')->comment('ИД сообщения');
            $table->foreign('crm_deal_mail_id')->references('id')->on('crm_deal_mails')->cascadeOnDelete();
            $table->string('title')->comment('Наименование файла');
            $table->string('path')->comment('Путь к сохраненному файлу');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_mail_attachments');
    }
};
