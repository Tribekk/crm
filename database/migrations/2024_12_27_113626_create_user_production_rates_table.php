<?php

use App\Models\User;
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
        Schema::create('user_production_rates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->comment('ИД пользователя');
            $table->foreign('user_id')->references('id')->on('users');
            $table->integer('year')->comment('Год');
            $table->integer('month')->comment('Месяц');
            $table->integer('value')->default(0)->comment('Значение показателя');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_production_rates');
    }
};
