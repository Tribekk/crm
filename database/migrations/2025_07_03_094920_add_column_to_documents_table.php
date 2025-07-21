<?php

use App\Models\Document;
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
        Schema::table('documents', function (Blueprint $table) {
            $table->string('method')->default('MANUALLY')->comment('Способ генерации');
        });
        $documents = Document::all();
        /** @var Document $document */
        foreach ($documents as $document) {
            $document->method = $document->generators->first()->method ?? 'MANUALLY';
            $document->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn('method');
        });
    }
};
