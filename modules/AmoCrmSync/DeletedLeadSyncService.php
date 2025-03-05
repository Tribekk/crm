<?php

namespace Modules\AmoCrmSync;

use App\Crm\Models\CrmDeal;
use App\Crm\Modules\Deal\Repository\DealRepository;
use App\Source\AmoCrm\AmoCrmSource;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

/**
 * Class DeletedLeadSyncService
 *
 * @package Modules\AmoCrmSync
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DeletedLeadSyncService
{
    private AmoCrmSource $source;
    private DealRepository $repository;

    public function __construct(private readonly Carbon $from, private readonly Carbon|null $to)
    {
        $this->source = new AmoCrmSource();
        $this->repository = new DealRepository();
    }

    /**
     * @return void
     */
    public function start(): void
    {
        $page = 1;
        do {
            $filter = [
                'updated_at' => ['from' => $this->from->timestamp],
                'pipeline_id' => [3965530, 3966382],
            ];
            if (!empty($this->to)) {
                $filter['updated_at']['to'] = $this->to->timestamp;
            }
            $response = $this->source->getLeads([
                'filter' => $filter,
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
            // Log::channel('lead-sync')->info('DELETE: ' . $lead->id);
        }
    }
}
