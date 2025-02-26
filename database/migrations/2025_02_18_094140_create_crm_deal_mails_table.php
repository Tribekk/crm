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
        Schema::create('crm_deal_mails', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('mail_id');
            $table->timestamps();
            $table->uuid('crm_deal_id')->comment('ИД сделки');
            $table->foreign('crm_deal_id')->references('id')->on('crm_deals')->cascadeOnDelete();
            $table->string('from')->comment('Отправитель');
            $table->string('to')->comment('Получатель');
            $table->dateTime('date')->nullable()->comment('Дата');
            $table->string('subject')->nullable()->comment('Заголовок');
            $table->text('body')->nullable()->comment('Содержимое письма');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_mails');
    }
};
