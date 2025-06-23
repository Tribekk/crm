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
        Schema::table('document_generators', function (Blueprint $table) {
            $table->dropColumn('rule_organization_legal_form');
            $table->string('rule_organization')->nullable()->comment('Правило: организация');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_generators', function (Blueprint $table) {
            $table->string('rule_organization_legal_form')->default('ALL')->comment('Правило: ЮЛ или ИП');
            $table->dropColumn('rule_organization');
        });
    }
};
