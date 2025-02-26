<?php

namespace App\Crm\Modules\Deal\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealMail;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DealMailRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealMail::class;
    }

    /**
     * @param CrmDeal $deal
     * @param string  $email
     *
     * @return Collection
     */
    public function getByDealAndEmail(CrmDeal $deal, string $email): Collection
    {
        $builder = $this->getQuery();
        $builder = $builder->where('crm_deal_id', $deal->id)
            ->where(function (Builder $query) use ($email) {
                $query->where('from', $email)
                    ->orWhere('to', $email);
            })
            ->orderBy('date');
        return $builder->get();
    }
}
