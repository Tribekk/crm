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
        Schema::create('bid_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('document_package_id')->comment('ИД документа из пакета');
            $table->uuid('bid_id')->comment('Заявка');
            $table->text('comment')->nullable()->comment('Комментарий');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bid_documents');
    }
};
