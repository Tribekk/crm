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
            $table->string('rule_package')->nullable()->comment('Пакет');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_generators', function (Blueprint $table) {
            $table->dropColumn('rule_package');
        });
    }
};
