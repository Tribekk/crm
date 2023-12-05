<?php

namespace App\Models\Bids;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Base\Address;
use App\Enums\DeliveryTypeEnum;
use App\Enums\DeliveryStateEnum;
use App\Enums\DeliveryUrgencyEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Delivery\CastState;
use App\Models\Casts\Delivery\CastType;
use App\Models\Casts\Delivery\CastUrgency;
use Ramsey\Uuid\Uuid;

/**
 * @property int                   $bid_id
 * @property string|null           $receipt_code    Номер квитанции об отправке (трек-код)
 * @property string|null           $recipient_fio   ФИО получателя
 * @property string|null           $contact_fio     ФИО контактного лица
 * @property string|null           $contact_phone   Телефон контактного лица
 * @property string|null           $contact_email   Email контактного лица
 * @property string|null           $note            Дополнительная информация, комментарий
 * @property Carbon|null           $sent_at         Дата отправки
 * @property Address               $address         Адрес доставки
 * @property DeliveryTypeEnum|null $type            Тип доставки
 * @property DeliveryStateEnum     $state           Статус доставки
 * @property DeliveryUrgencyEnum   $urgency         Срочность
 * @property string|null           $urgency_comment Обоснование срочности - Важность
 *
 * @property-read Bid $bid
 */
class Delivery extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var array
     */
    protected $guarded = ['id'];


    /**
     * @var array
     */
    protected $casts = [
        'sent_at' => 'datetime',
        'address' => CastAddress::class,
        'type' => CastType::class,
        'state' => CastState::class,
        'urgency' => CastUrgency::class,
    ];

    /**
     * Дефолтные атрибуты
     *
     * @var array
     */
    protected $attributes = [
        'state' => DeliveryStateEnum::NOT_REQUESTED,
    ];

    /**
     * @return BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
