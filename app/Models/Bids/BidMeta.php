<?php

namespace App\Models\Bids;

use App\Models\Casts\CastJsonArray;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BidMeta
 *
 * @property array $foreign_state Внешнее состояние(статус) заявки
 * @property array $integration_info Дополнительная интеграционная информация
 * @property Carbon|null $bank_created_at Дата создания заявки в банке
 *
 * @property-read  Bid $bid Заявка
 * @property string|null $root_external_id Корневой внешний идентификатор(используется только для Элфин)
 * @package App\Models
 *
 */
class BidMeta extends Model
{
    use HasFactory;

    protected $table = 'bid_meta';

    protected $casts = [
        'foreign_state' => CastJsonArray::class,
        'integration_info' => CastJsonArray::class,
        'bank_created_at' => 'datetime',
    ];

    protected $guarded = [
        'id'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class, 'bid_id', 'id');
    }
}
