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
        Schema::create('personnel_department_income', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('department_id')->comment('ИД отдела');
            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
            $table->date('from')->comment('Дата начала периода');
            $table->date('to')->comment('Дата окончания периода');
            $table->float('income_plan')->nullable()->comment('Планируемый доход');
            $table->float('income')->nullable()->comment('Фактический доход');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnel_department_income');
    }
};
