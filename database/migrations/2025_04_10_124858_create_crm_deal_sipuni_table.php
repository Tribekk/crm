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
        Schema::create('crm_deal_sipuni', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sipuni_id')->comment('ИД записи SIPUNI');
            $table->uuid('crm_deal_id')->comment('ИД сделки');
            $table->foreign('crm_deal_id')->references('id')->on('crm_deals')->cascadeOnDelete();
            $table->timestamps();
            $table->string('type')->comment('Тип');
            $table->string('status')->comment('Статус');
            $table->dateTime('date')->comment('Дата и время звонка');
            $table->string('scheme')->comment('Схема');
            $table->string('from')->comment('Откуда');
            $table->string('to')->comment('Куда');
            $table->string('to_answer')->nullable()->comment('Кто ответил');
            $table->integer('call_duration')->nullable()->comment('Длительность звонка, сек.');
            $table->integer('conversation_duration')->nullable()->comment('Длительность разговора, сек.');
            $table->integer('response_time')->nullable()->comment('Время ответа, сек.');
            $table->string('label')->nullable()->comment('Метка');
            $table->string('initiator')->nullable()->comment('Инициатор');
            $table->string('path')->nullable()->comment('Запись');
            $table->boolean('is_new_client')->default(false)->comment('Признак: новый клиент');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_deal_sipuni');
    }
};
