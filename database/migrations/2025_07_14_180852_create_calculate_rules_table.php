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
        Schema::create('calculate_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();

            $table->uuid('calculate_customer_id');
            $table->uuid('calculate_bank_id');

            $table->boolean('is_block')->default(false)->comment('Признак ЧС');

            $table->float('sum_min')->nullable()->comment('Мин. сумма гарантии');
            $table->float('sum_max')->nullable()->comment('Макс. сумма гарантии');

            $table->integer('period_min')->nullable()->comment('Мин. срок гарантии (дни)');
            $table->integer('period_max')->nullable()->comment('Макс. срок гарантии (дни)');

            $table->jsonb('product_types')->nullable()->comment('Допустимые виды закупки');
            $table->jsonb('product_purposes')->nullable()->comment('Допустимые виды гарантии');

            $table->float('rate')->nullable()->comment('Индивидуальная ставка');

            // Индексы и связи
            $table->index(['calculate_customer_id']);
            $table->index(['calculate_bank_id']);

            $table->foreign('calculate_customer_id')->references('id')->on('calculate_customers')->onDelete('cascade');
            $table->foreign('calculate_bank_id')->references('id')->on('calculate_banks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculate_rules');
    }
};
