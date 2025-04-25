<?php

namespace App\Modules\Crm\Models;

use App\Models\Traits\Taskable;
use App\Modules\Crm\Enums\DealCommissionPaymentStatus;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Base\Traits\Commentable;
use App\Modules\Crm\Modules\Base\Traits\Eventable;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

/**
 * @property string                       $id
 * @property string                       $deal_id                                    ИД сделки
 * @property ?float                       $budget_company                             Бюджет на компанию
 * @property ?float                       $agents_commission                          Суммарная комиссия агентов
 * @property ?float                       $rate                                       Тариф на банк/портал
 * @property ?float                       $commission                                 Сумма комиссионного вознаграждения
 * @property ?DealCommissionPaymentStatus $commission_payment_status                  Статус оплаты КВ
 * @property ?float                       $price                                      Стоимость услуг, без учета НДС
 * @property ?float                       $vat                                        НДС, %
 * @property ?float                       $vat_sum                                    НДС, руб.
 * @property ?float                       $budget                                     Бюджет на нас - "ананас" (стоимость услуг, с учетом НДС)
 * @property ?Carbon                      $budget_paid_for                            Дата оплаты "ананаса"
 * @property ?float                       $income_by_budget                           Доход от бюджета
 * @property ?float                       $income_manager_by_budget                   Доход менеджера от бюджета
 * @property ?float                       $income_leader_by_budget                    Доход руководителя от бюджета
 * @property ?float                       $net_income_by_budget                       Чистый доход от бюджета
 * @property ?float                       $income_by_commission                       Доход от комиссии
 * @property ?float                       $income_manager_by_commission               Доход менеджера от комиссии
 * @property ?float                       $income_leader_by_commission                Доход руководителя от комиссии
 * @property ?float                       $net_income_by_commission                   Чистый доход от комиссии
 * @property ?float                       $income                                     Доход итоговый
 * @property ?float                       $income_manager                             Доход менеджера итоговый
 * @property ?float                       $income_leader                              Доход руководителя итоговый
 * @property ?float                       $net_income                                 Чистый доход итоговый
 *
 * @property-read CrmDeal                 $deal
 * @property-read Collection<CrmEvent>    $events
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
        'budget_paid_for' => 'datetime',
        'income_by_budget' => 'float',
        'income_manager_by_budget' => 'float',
        'income_leader_by_budget' => 'float',
        'net_income_by_budget' => 'float',
        'income_by_commission' => 'float',
        'income_manager_by_commission' => 'float',
        'income_leader_by_commission' => 'float',
        'net_income_by_commission' => 'float',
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
