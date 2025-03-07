<?php

namespace App\Modules\Crm\Modules\Deal\Service;

use App\Jobs\Deal\DealMailJob;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Deal\Repository\DealMailRepository;
use Illuminate\Support\Collection;

readonly class DealMailService
{
    public function __construct(
        private DealMailRepository $repository
    )
    {
    }

    /**
     * @param CrmDeal $deal
     *
     * @return Collection
     */
    public function getMails(CrmDeal $deal): Collection
    {
        $emails = $this->getEmails($deal);
        $result = new Collection();
        foreach ($emails as $email) {
            $result->push([
                'email' => $email,
                'items' => $this->repository->getByDealAndEmail($deal, $email)
            ]);
        }
        DealMailJob::dispatch($deal, $emails);
        return $result;
    }

    private function getEmails($deal): Collection
    {
        $emails = collect([$deal->company->entity->contact_email ?? null]);
        if ($deal->company ?? null) {
            $emails = $emails->merge(
                $deal->company->entity->contacts->pluck('emails')->map(fn($item) => $item[0]['value'] ?? null)
            );
        }
        return $emails->filter(fn($item) => !empty($item));
    }
}
