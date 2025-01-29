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
        Schema::dropIfExists('project_configs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('project_configs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->string('type')->unique()->nullable();
            $table->string('key')->unique()->nullable();
            $table->boolean('enabled')->default(false);
            $table->jsonb('data')->nullable();

            $table->timestamps();
        });
    }
};
