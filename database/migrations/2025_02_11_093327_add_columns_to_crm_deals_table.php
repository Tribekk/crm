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
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->date('planned_date')->nullable()->comment('Планируемая дата');
            $table->float('preliminary_budget')->nullable()->comment('Предварительный бюджет');
            $table->string('product_purpose')->nullable()->comment('Тип БГ/продукта');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deals', function (Blueprint $table) {
            $table->dropColumn('planned_date');
            $table->dropColumn('preliminary_budget');
            $table->dropColumn('product_purpose');
        });
    }
};
