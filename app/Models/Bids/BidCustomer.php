<?php

namespace App\Models\Bids;

use App\Models\Entity\Entity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int         $id
 * @property int         $bid_id
 * @property int         $entity_id
 * @property string|null $enumeration_code         Код в Сводном Перечне Заказчиков
 * @property string|null $participant_code         Идентификационный код участника (ИКУ)
 * @property int|null    $region_code              Код региона заказчика
 *
 * @property-read Bid    $bid
 * @property-read Entity $entity
 */
class BidCustomer extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $guarded = ['id'];

    /**
     * @return BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * @return BelongsTo
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }
}
