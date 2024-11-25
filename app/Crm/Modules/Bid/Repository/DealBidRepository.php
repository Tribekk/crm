<?php

namespace App\Crm\Modules\Bid\Repository;

use App\Crm\Models\CrmDeal;
use App\Crm\Models\CrmDealBid;
use App\Crm\Modules\Base\Repository\AbstractRepository;
use App\Crm\Modules\Deal\Dto\ChangeStateDto;
use App\Crm\Modules\Deal\Dto\CreateDealDto;
use App\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use App\Modules\Tasks\Models\Task;
use App\Modules\Tasks\Repository\TaskRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DealBidRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDealBid::class;
    }

    public function getByDeal(CrmDeal $deal): Collection
    {
        return CrmDealBid::where('crm_deal_id', $deal->id)->with('statuses')->get();
    }
}
