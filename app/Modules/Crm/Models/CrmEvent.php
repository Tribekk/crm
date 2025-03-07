<?php

namespace App\Modules\Crm\Models;

use App\Models\Casts\CastJsonArray;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $id
 * @property string $user_id
 * @property string $event
 * @property array  $content
 * @property string $eventable_type
 * @property string $eventable_id
 * @property Carbon $created_at
 *
 * @property-read Model $eventable
 */
class CrmEvent extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'content' => CastJsonArray::class,
    ];

    public function eventable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }
}
