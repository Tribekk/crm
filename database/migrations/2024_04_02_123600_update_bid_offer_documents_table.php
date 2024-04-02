<?php

use App\Models\Documents\BidDocument;
use App\Models\Documents\BidOfferDocument;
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
        $bidDocuments = BidDocument::join('document_packages', 'bid_documents.document_package_id', 'document_packages.id')
            ->select('bid_documents.*')
            ->where('document_packages.type', 'offer')
            ->get();

        /** @var BidDocument $bidDocument */
        foreach ($bidDocuments as $bidDocument) {
            $offer = $bidDocument->bid->offers->first();
            if (!$offer) {
                continue;
            }
            BidOfferDocument::create([
                'document_package_id' => $bidDocument->document_package_id,
                'bid_offer_id' => $offer->id,
                'comment' => $bidDocument->comment,
                'title' => $bidDocument->title,
                'description' => $bidDocument->description,
                'is_required' => $bidDocument->is_required,
            ]);
            $bidDocument->delete();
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
