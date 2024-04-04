<?php

use App\Models\Bids\BidOffer;
use App\Service\Bid\Documents\BidOfferDocumentService;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $offers = BidOffer::get();
        foreach ($offers as $offer) {
            (new BidOfferDocumentService($offer))->create();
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
