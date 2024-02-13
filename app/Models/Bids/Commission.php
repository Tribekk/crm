<?php

namespace App\Models\Bids;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class Commission
 *
 * @property string   $bid_id                              ИД заявки
 * @property float    $tariff_value                        Значение тарифа
 * @property string   $tariff_type                         Тип тарифа
 * @property string   $bank                                Банк
 * @property float    $bank_commission                     Комиссия банка
 * @property float    $reward_percent                      КВ агента в процентах
 * @property float    $reward_value                        КВ агента в рублях
 * @property float    $final_commission                    Комиссия заявки
 *
 * @property float    $basic_commission                    Базовая Комиссия по тарифу (данное значение включает в себя так же базовое КВ агента)
 * @property float    $final_reward                        Итоговое КВ агента в рублях
 * @property float    $final_reward_percent                КВ % агента от итоговой суммы
 *
 * @property-read Bid $bid
 *
 * @package     App\Models
 *
 */
class Commission extends Model
{
    use HasUuids, HasFactory, ChangeModelTrait;

    /** @var string[] */
    protected $guarded = ['id'];

    /** @var string[] */
    protected $casts = [
        'final_commission' => 'float',
        'bank_commission' => 'float',
        'final_reward' => 'float',
        'final_reward_percent' => 'float',
        'reward_value' => 'float',
        'finalReward' => 'float',
        'tariff_value' => 'float',
    ];

    /**
     * Заявка
     *
     * @return BelongsTo|Bid
     */
    public function bid(): BelongsTo|Bid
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
