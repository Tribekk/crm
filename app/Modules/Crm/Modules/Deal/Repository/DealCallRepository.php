<?php

namespace App\Modules\Crm\Modules\Deal\Repository;

use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Models\CrmDealMail;
use App\Modules\Crm\Models\CrmDealSipuni;
use App\Modules\Crm\Modules\Base\Repository\AbstractRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DealCallRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealSipuni::class;
    }

    /**
     * @param CrmDeal $deal
     * @param string  $phone
     *
     * @return Collection
     */
    public function getByDealAndPhone(CrmDeal $deal, string $phone): Collection
    {
        $builder = $this->getQuery();
        $builder = $builder->where('crm_deal_id', $deal->id)
            ->where(function (Builder $query) use ($phone) {
                $query->where('from', $phone)
                    ->orWhere('to', $phone);
            })
            ->orderBy('date');
        return $builder->get();
    }
}
