<?php

use App\Models\Documents\DocumentPackage;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $documents = DocumentPackage::where('type', 'questionnaire')->get();
        foreach ($documents as $i => $document) {
            $document->sort = $i;
            $document->save();
        }
        $documents = DocumentPackage::where('type', 'offer')->get();
        foreach ($documents as $i => $document) {
            $document->sort = $i;
            $document->save();
        }
        $documents = DocumentPackage::where('type', 'issue')->get();
        foreach ($documents as $i => $document) {
            $document->sort = $i;
            $document->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('document_packages', function (Blueprint $table) {
            //
        });
    }
};
