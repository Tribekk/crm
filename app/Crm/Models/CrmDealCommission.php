<?php

namespace App\Crm\Models;

use App\Crm\Enums\DealBudgetPaymentStatus;
use App\Crm\Enums\DealCommissionPaymentStatus;
use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Commentable;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Models\Traits\Taskable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string                   $id
 * @property string                   $deal_id                     ИД сделки
 * @property ?float                   $budget_company              Бюджет на компанию
 * @property ?float                   $agents_commission           Суммарная комиссия агентов
 * @property ?float                   $rate                        Тариф на банк/портал
 * @property ?float                   $commission                  Сумма комиссионного вознаграждения
 * @property ?float                   $commission_payment_status   Статус оплаты КВ
 * @property ?float                   $price                       Стоимость услуг, без учета НДС
 * @property ?float                   $vat                         НДС, %
 * @property ?float                   $vat_sum                     НДС, руб.
 * @property ?float                   $budget                      Бюджет на нас - "ананас" (стоимость услуг, с учетом НДС)
 * @property ?DealBudgetPaymentStatus $budget_payment_status       Статус оплаты "ананаса"
 * @property ?float                   $income                      Доход
 * @property ?float                   $income_manager              Доход менеджера
 * @property ?float                   $income_leader               Доход руководителя
 * @property ?float                   $net_income                  Чистый доход
 *
 * @property-read CrmDeal             $deal
 */
class CrmDealCommission extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;
    use Commentable;
    use Taskable;

    protected $guarded = ['id'];

    protected $casts = [
        'budget_company' => 'float',
        'rate' => 'float',
        'commission' => 'float',
        'commission_payment_status' => DealCommissionPaymentStatus::class,
        'price' => 'float',
        'vat' => 'float',
        'vat_sum' => 'float',
        'budget' => 'float',
        'budget_payment_status' => DealBudgetPaymentStatus::class,
        'income' => 'float',
        'income_manager' => 'float',
        'income_leader' => 'float',
        'net_income' => 'float',
    ];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(CrmDeal::class, 'deal_id');
    }
}
