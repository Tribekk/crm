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
        Schema::create('crm_comment_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('crm_comment_id')->comment('ИД примечания');
            $table->foreign('crm_comment_id')->references('id')->on('crm_comments')->cascadeOnDelete();
            $table->string('path')->comment('Путь к файлу');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_comment_files');
    }
};
