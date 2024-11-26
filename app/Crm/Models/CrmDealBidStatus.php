<?php

namespace App\Crm\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string  $id
 * @property string  $crm_bid_id
 * @property int     $bid_id
 * @property string  $bank_slug
 * @property integer $status
 */
class CrmDealBidStatus extends Model
{
    use HasUuids;

    protected $table = 'crm_deal_yofin_bid_statuses';

    protected $guarded = ['id'];

    protected $casts = [
        'bid_id' => 'integer',
        'status' => 'integer',
    ];
}
