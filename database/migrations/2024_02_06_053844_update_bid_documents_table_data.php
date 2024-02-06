<?php

use App\Models\Documents\BidDocument;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $documents = BidDocument::get();
        /** @var BidDocument $document */
        foreach ($documents as $document) {
            $document->title = $document->documentPackage->title ?? null;
            $document->description = $document->documentPackage->description ?? null;
            $document->is_required = $document->documentPackage->is_required ?? true;
            $document->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
