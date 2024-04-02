<?php

namespace App\Models\Bids;

use App\Models\Casts\Bid\CastTariffType;
use App\Models\Directories\DirectoryBank;
use App\Models\Documents\BidOfferDocument;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Class BidOffer
 *
 * @property string                            $id                                          ИД
 * @property string                            $bid_id                                      ИД заявки
 * @property string|null                       $bank_id                                     ИД банка из справочника
 * @property string                            $tariff_type                                 Тип тарифа
 * @property float                             $tariff_value                                Значение тарифа
 * @property float                             $bank_commission                             Комиссия банка
 * @property float                             $reward_percent                              КВ агента в процентах
 * @property float                             $reward_value                                КВ агента в рублях
 * @property float                             $final_commission                            Комиссия заявки
 * @property string|null                       $desired_bank_id                             ИД желаемого банка
 * @property float|null                        $desired_tariff_value                        Желаемый тариф
 * @property float|null                        $desired_bank_commission                     Комиссия банка (желаемая)
 * @property float|null                        $desired_reward_percent                      Желаемый КВ агента в процентах
 * @property float|null                        $desired_reward_value                        КВ агента в рублях (желаемый)
 * @property float|null                        $desired_final_commission                    Комиссия заявки (желаемая)
 * @property boolean                           $is_selected                                 Выбранное предложение
 *
 * @property-read Bid                          $bid
 * @property-read BidOffer                     $parent                                      Родительское предложение
 * @property-read BidOffer                     $desired                                     Пожелания агента
 * @property-read DirectoryBank                $bank                                        Банк
 * @property-read DirectoryBank                $desiredBank                                 Желаемый банк
 * @property-read Collection<BidOfferDocument> $documents                                   Документы предложения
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
        'desired_tariff_value' => 'float',
        'desired_bank_commission' => 'float',
        'desired_reward_percent' => 'float',
        'desired_reward_value' => 'float',
        'desired_final_commission' => 'float',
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

    /**
     * Банк
     *
     * @return BelongsTo|Bid
     */
    public function bank(): BelongsTo|Bid
    {
        return $this->belongsTo(DirectoryBank::class, 'bank_id');
    }

    /**
     * Желаемый банк
     *
     * @return BelongsTo|Bid
     */
    public function desiredBank(): BelongsTo|Bid
    {
        return $this->belongsTo(DirectoryBank::class, 'desired_bank_id');
    }

    /**
     * @return HasMany|Collection
     */
    public function documents(): HasMany|Collection
    {
        return $this->hasMany(BidOfferDocument::class, 'bid_offer_id', 'id');
    }
}
