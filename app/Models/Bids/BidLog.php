<?php

namespace App\Models\Bids;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * App\Models\BidLog
 *
 * @property string          $id
 * @property string          $event
 * @property string          $description
 * @property string          $bid_id
 * @property string|null     $user_id
 * @property Collection|null $properties
 * @property Carbon|null     $created_at
 * @property Carbon|null     $updated_at
 */
class BidLog extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    protected $casts = [
        'properties' => 'collection',
    ];

    public static function create($bidId, $event, $description, $properties = []): void
    {
        $model = new self();
        $model->user_id = Auth::id() ?? null;
        $model->bid_id = $bidId;
        $model->event = $event;
        $model->properties = $properties;
        $model->description = $description;
        $model->save();
    }
}
