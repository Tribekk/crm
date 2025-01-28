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
        Schema::table('directory_organizations', function (Blueprint $table) {
            $table->integer('vat')->nullable()->comment('Ставка НДС, %');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('directory_organizations', function (Blueprint $table) {
            $table->dropColumn('vat');
        });
    }
};
