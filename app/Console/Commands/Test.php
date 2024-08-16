<?php

namespace App\Console\Commands;

use App\Models\Bids\Bid;
use App\Models\Bids\BidOffer;
use App\Repository\Bid\Documents\DocumentPackageRepository;
use Illuminate\Console\Command;
use App\Service\Bid\Documents\BidDocumentService;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test-case';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /** @var Bid $bid */
        $bid = Bid::firstWhere('number_request', '=', '000158/24');
        /** @var BidOffer $offer */
        $offer = $bid->offers->first();
        dd($offer->documents);
    }
}
