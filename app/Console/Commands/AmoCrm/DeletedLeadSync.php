<?php

namespace App\Console\Commands\AmoCrm;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Repository\DealRepository;
use App\Source\AmoCrm\AmoCrmSource;
use App\Source\Broker\BrokerSource;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Class SendingMessages
 *
 * @package App\Console\Commands
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DeletedLeadSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'amo-crm-lead-deleted-sync {from?} {to?}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Синхронизация удаленных лидов';
    private AmoCrmSource $source;
    private DealRepository $repository;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        try {
            $this->source = new AmoCrmSource();
            $this->repository = new DealRepository();
        } catch (Exception $exception) {
            return;
        }

        $from = $this->argument('from') ? Carbon::parse($this->argument('from')) : Carbon::now()->addMonths(-1);
        $to = $this->argument('to') ? Carbon::parse($this->argument('to')) : Carbon::now();

        $page = 1;
        do {
            $response = $this->source->getLeads([
                'filter' => ['created_at' => ['from' => $from->timestamp, 'to' => $to->timestamp]],
                'order' => ['created_at' => ['desc']],
                'page' => $page,
                'with' => 'only_deleted'
            ]);
            $leads = collect($response->_embedded->leads ?? []);
            $this->deleteLeads(collect($response->_embedded->leads ?? []));
            $page += 1;
        } while ($leads->isNotEmpty());
    }

    /**
     * @param Collection $leads
     *
     * @return void
     */
    private function deleteLeads(Collection $leads): void
    {
        foreach ($leads as $lead) {
            /** @var CrmDeal $deal */
            $deal = CrmDeal::where('amo_crm_id', $lead->id)->first();
            if ($deal) {
                $this->repository->performDeleteById($deal->id);
            }
            Log::info('DELETE: ' . $lead->id);
        }
    }
}
