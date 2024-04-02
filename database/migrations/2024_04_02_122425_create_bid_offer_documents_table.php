<?php

use App\Models\Documents\BidDocument;
use App\Models\Documents\BidOfferDocument;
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
        Schema::create('bid_offer_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('document_package_id')->comment('ИД документа из пакета');
            $table->uuid('bid_offer_id')->comment('Предложение заявки');
            $table->text('comment')->nullable()->comment('Комментарий');
            $table->text('title')->nullable()->comment('Наименование документа');
            $table->text('description')->nullable()->comment('Описание документа');
            $table->boolean('is_required')->default(false)->comment('Признак: документ обязателен');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bid_offer_documents');
    }
};
