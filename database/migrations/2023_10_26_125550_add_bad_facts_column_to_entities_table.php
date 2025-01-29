<?php

use App\Enums\NegativeFactsEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->enum('negative_facts', array_values(NegativeFactsEnum::toArray()))->nullable()->comment('Негативные факторы по клиенту на момент предоставления документов в Банк');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entities', function (Blueprint $table) {
            $table->dropColumn('negative_facts');
        });
    }
};
