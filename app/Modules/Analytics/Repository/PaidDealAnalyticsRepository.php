<?php

namespace App\Modules\Analytics\Repository;

use App\Modules\Analytics\Dto\FilterDTO;
use Illuminate\Support\Facades\DB;

class PaidDealAnalyticsRepository
{
    protected string $select = "SELECT TO_CHAR(crm_deals.paid_for, 'YYYY-MM-01') as period,
       entities.full_name,
       entities.inn,
       crm_deals.product_type,
       crm_deals.paid_for,
       'БАНК'                                       as issued_type, -- Банк/Портал выдачи
       'ЛК'                                         as profile_type, -- ЛК выдачи
       (crm_deals.exec_sum + crm_deals.credit_sum)::float  as sum,
       10000                                        as issued_rate, -- Тариф на банк/портал
       1000                                         as commission, --Сумма комиссионного вознаграждения
       crm_deals.source_type,
       'Иванов Иван'                                as agent_fio, -- ФИО Агента
       crm_deals.client_type,
       1000                                         as manager_commission, -- Комиссионное вознаграждение агента/клиента
       'ОПЛАЧЕН'                                    as paid_state, -- Статус оплаты агенту/клиенту
       1000                                         as income, -- Доход ФКЦ
       managers.fio                                 as manager_fio,
       1000                                         as manager_income, -- ЗП Менеджера
       'Иванов Иван'                                as leader_fio, -- ФИО Руководителя
       1000                                         as leader_income, -- ЗП РОП
       1000                                         as company_income -- Доходы компании
FROM crm_deals
         JOIN crm_companies ON crm_companies.id = crm_deals.company_id
         JOIN entities ON entities.id = crm_companies.entity_id
         JOIN users as managers ON managers.id = crm_deals.manager_user_id
WHERE crm_deals.state = 'PAID' AND crm_deals.paid_for >= :from AND crm_deals.paid_for <= :to
    ";

    /**
     * @param FilterDTO $filter
     *
     * @return array
     */
    public function analytics(FilterDTO $filter): array
    {
        return DB::select($this->select, [
            'from' => $filter->getFrom(),
            'to' => $filter->getTo(),
        ]);
    }
}
