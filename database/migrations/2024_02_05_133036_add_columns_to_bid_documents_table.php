<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bid_documents', function (Blueprint $table) {
            $table->string('title')->nullable()->comment('Наименование документа');
            $table->text('description')->nullable()->comment('Описание документа');
            $table->boolean('is_required')->default(false)->comment('Признак: документ обязателен');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bid_documents', function (Blueprint $table) {
            $table->dropColumn('title');
            $table->dropColumn('description');
            $table->dropColumn('is_required');
        });
    }
};
