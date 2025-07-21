<?php

use App\Models\DocumentGenerator;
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
            $table->dropColumn('method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_generators', function (Blueprint $table) {
            $table->string('method')->default('MANUALLY')->comment('Способ генерации');
        });
        $generators = DocumentGenerator::all();
        /** @var DocumentGenerator $generator */
        foreach ($generators as $generator) {
            $generator->method = $generator->document->method ?? 'MANUALLY';
            $generator->save();
        }
    }
};
