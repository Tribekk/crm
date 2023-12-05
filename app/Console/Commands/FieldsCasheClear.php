<?php

namespace App\Console\Commands;

use App\Models\Bids\Bid;
use App\Service\Bid\Anketa\Fields\AnketaFieldsCacheService;
use Illuminate\Console\Command;

class FieldsCasheClear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fields-cache:clear {bid}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Очистить кеш полей заявки';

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
        (new AnketaFieldsCacheService())->clearCacheForBid($bid);
        $this->info("Заявка {$bid->number_request}: кеш очищен");
    }
}
