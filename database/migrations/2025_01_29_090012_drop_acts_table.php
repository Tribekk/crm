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
        Schema::dropIfExists('acts');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('acts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->float('sum')->comment('Сумма БГ');
            $table->float('count')->comment('Кол-во БГ');
            $table->float('commission')->comment('Сумма КВ');
            $table->timestamp('date')->index()->comment('Дата акта');
            $table->dateTime('paid_at')->nullable()->comment('Дата и время статуса оплаты');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');
            $table->float('commission_tax')->comment('НДС');
            $table->dateTime('accepted')->nullable()->comment('Временная отметка: когда принят акт');
        });
    }
};
