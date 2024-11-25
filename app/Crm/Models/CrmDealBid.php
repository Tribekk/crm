<?php

namespace App\Crm\Models;

use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Commentable;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Models\Traits\Taskable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                            $id
 * @property string                            $crm_deal_id
 * @property integer                           $bid_id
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
 */
class CrmDealBid extends Model
{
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
        return $this->hasMany(CrmDealBidStatus::class, 'id', 'crm_bid_id');
    }
}
