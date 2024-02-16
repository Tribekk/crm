<?php

namespace App\Console\Commands;

use App\Models\Bids\Bid;
use Illuminate\Console\Command;
use App\Service\Bid\Documents\BidDocumentService;

class BidDocumentsRefresh extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bid-documents:refresh {bid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Обновить документы заявки из пакета';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        /** @var Bid $bid */
        $bid = Bid::find($this->argument('bid'));
        if (!$bid) {
            $this->warn('Заявка не найдена');
            return;
        }
        (new BidDocumentService($bid))->createDocuments();
        $this->info("Заявка {$bid->number_request}: документы обновлены");
    }
}
