<?php

namespace App\Modules\Crm\Models;

use App\Enums\CrmEventEnum;
use App\Models\Casts\CastJsonArray;
use App\Models\User;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string $id
 * @property string $user_id
 * @property CrmEventEnum $event
 * @property array  $content
 * @property string $eventable_type
 * @property string $eventable_id
 * @property Carbon $created_at
 *
 * @property-read Model $eventable
 * @property-read User $user
 */
class CrmEvent extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'content' => CastJsonArray::class,
        'event' => CrmEventEnum::class,
    ];

    public function eventable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
