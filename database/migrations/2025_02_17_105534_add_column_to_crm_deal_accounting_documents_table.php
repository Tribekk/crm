<?php

use App\Crm\Models\CrmDealAccountingDocument;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('crm_deal_accounting_documents', function (Blueprint $table) {
            $table->string('title')->nullable()->comment('Заголовок документа');
        });
        DB::update("UPDATE crm_deal_accounting_documents
            SET title = CONCAT(documents.title, ' №', number, ' от ', TO_CHAR(date, 'dd.mm.yyyy'))
            FROM documents
            WHERE documents.id = crm_deal_accounting_documents.document_id");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_deal_accounting_documents', function (Blueprint $table) {
            $table->dropColumn('title');
        });
    }
};
