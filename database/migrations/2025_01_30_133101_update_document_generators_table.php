<?php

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
        DB::update("UPDATE document_generators SET rule_legal_form = 'ALL'");
        Schema::table('document_generators', function (Blueprint $table) {
            $table->string('rule_legal_form')->default('ALL')->comment('Правило: ЮЛ или ИП')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_generators', function (Blueprint $table) {
            $table->string('rule_legal_form')->nullable()->comment('Правило: ЮЛ или ИП')->change();
        });
    }
};
