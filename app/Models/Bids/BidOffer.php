<?php

namespace App\Models\Bids;

use App\Models\Casts\Bid\CastTariffType;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class BidOffer
 *
 * @property string      $bid_id                              ИД заявки
 * @property string|null $bank                                Банк
 * @property string      $tariff_type                         Тип тарифа
 * @property float       $tariff_value                        Значение тарифа
 * @property float       $bank_commission                     Комиссия банка
 * @property float       $reward_percent                      КВ агента в процентах
 * @property float       $reward_value                        КВ агента в рублях
 * @property float       $final_commission                    Комиссия заявки
 * @property boolean     $is_selected                         Выбранное предложение
 *
 * @property-read Bid    $bid
 *
 * @package App\Models\Bids
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidOffer extends Model
{
    use HasUuids, HasFactory, ChangeModelTrait;

    /** @var string[] */
    protected $guarded = ['id'];

    /** @var string[] */
    protected $casts = [
        'tariff_type' => CastTariffType::class,
        'tariff_value' => 'float',
        'bank_commission' => 'float',
        'reward_percent' => 'float',
        'reward_value' => 'float',
        'final_commission' => 'float',
        'is_selected' => 'bool',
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
}
