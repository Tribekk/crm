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
        Schema::dropIfExists('address');
        Schema::create('addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('region')->nullable()->comment('Регион');
            $table->string('postcode')->nullable()->comment('Индекс');
            $table->string('street')->nullable()->comment('Улица');
            $table->string('building')->nullable()->comment('Дом');
            $table->string('frame')->nullable()->comment('Корпус');
            $table->string('room')->nullable()->comment('Помещение');
            $table->timestamps();
            $table->index(['id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
