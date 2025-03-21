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
        Schema::dropIfExists('department_curators');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('department_curators', function (Blueprint $table) {
            $table->id();
            $table->uuid('department_id')->comment('ИД отдела');
            $table->foreign('department_id')->references('id')->on('departments');
            $table->uuid('user_id')->comment('ИД пользователя');
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamps();
        });
    }
};
