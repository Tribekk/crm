<?php

namespace App\Models\Bids;

use DateTimeInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\BidLog
 *
 * @property int                                 $id
 * @property string                              $event
 * @property string                              $description
 * @property int|null                            $bid_id
 * @property int|null                            $user_id
 * @property \Illuminate\Support\Collection|null $properties
 * @property \Carbon\Carbon|null                 $created_at
 * @property \Carbon\Carbon|null                 $updated_at
 */
class BidLog extends Model
{
    public $guarded = [];

    protected $casts = [
        'properties' => 'collection',
    ];

    public static function create($bidId, $event, $description, $properties = [])
    {
        $model = new self();
        $model->user_id = Auth::id() ?? null;
        $model->bid_id = $bidId;
        $model->event = $event;
        $model->properties = $properties;
        $model->description = $description;
        $model->save();
    }

    public static function changeStatus($bidId, $beforeStatus, $afterStatus)
    {
        $model = new self();
        $model->user_id = Auth::id() ?? null;
        $model->bid_id = $bidId;
        $model->event = 'change-bid-status';
        $model->properties = [
            'old' => ['status' => $beforeStatus],
            'attributes' => ['status' => $afterStatus],
        ];
        $model->description = 'Смена статуса';
        $model->save();
    }
}
