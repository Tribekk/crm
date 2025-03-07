<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                            $id
 * @property string                            $crm_deal_id
 * @property integer                           $bid_id
 * @property string                            $link
 * @property float                             $sum
 * @property string                            $inn
 * @property string                            $ogrn
 * @property ?string                           $purchase
 * @property Carbon                            $dateFinish
 * @property integer                           $product
 * @property integer                           $type
 * @property ?object                           $response
 *
 * @property-read Collection<CrmDealBidStatus> $statuses
 * @property-read Collection<CrmEvent>         $events
 */
class CrmDealBid extends Model implements EventableInterface
{
    use Eventable;
    use HasUuids;

    protected $table = 'crm_deal_yofin_bids';

    protected $guarded = ['id'];

    protected $casts = [
        'bid_id' => 'integer',
        'dateFinish' => 'date',
        'product' => 'integer',
        'type' => 'integer',
        'response' => 'object',
    ];

    public function statuses(): HasMany
    {
        return $this->hasMany(CrmDealBidStatus::class, 'crm_bid_id');
    }
}
