<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property string                    $id
 * @property string                    $crm_bid_id
 * @property int                       $bid_id
 * @property string                    $bank_slug
 * @property integer                   $status
 *
 * @property-read Collection<CrmEvent> $events
 */
class CrmDealBidStatus extends Model implements EventableInterface
{
    use Eventable;
    use HasUuids;

    protected $table = 'crm_deal_yofin_bid_statuses';

    protected $guarded = ['id'];

    protected $casts = [
        'bid_id' => 'integer',
        'status' => 'integer',
    ];
}
