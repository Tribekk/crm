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
       crm_deals.issued_channel,
       crm_deals.profile_type,
       (crm_deals.exec_sum + crm_deals.credit_sum)::float  as sum,
       crm_deals.rate::float, -- Тариф на банк/портал
       crm_deals.commission::float, -- Сумма комиссионного вознаграждения
       crm_deals.source_type,
       'Иванов Иван'                                        as agent_fio, -- ФИО Агента
       crm_deals.client_type,
       1000                                                 as agent_commission, -- Комиссионное вознаграждение агента/клиента
       'ОПЛАЧЕН'                                            as paid_state, -- Статус оплаты агенту/клиенту
       (crm_deals.commission - 1000)::float                 as income, -- Доход ФКЦ (commission - agent_commission)
       managers.fio                                         as manager_fio,
       500                                                  as manager_income, -- ЗП Менеджера
       leader.fio                                           as leader_fio, -- ФИО Руководителя
       500                                                  as leader_income, -- ЗП РОП
       ((crm_deals.commission - 1000) - 500 - 500)::float   as company_income -- Доходы компании ((commission - agent_commission) - manager_income - leader_income)
FROM crm_deals
         JOIN crm_companies ON crm_companies.id = crm_deals.company_id
         JOIN entities ON entities.id = crm_companies.entity_id
         JOIN users as managers ON managers.id = crm_deals.manager_user_id
         LEFT JOIN departments ON departments.id = managers.department_id
         LEFT JOIN users as leader ON leader.id = departments.leader_user_id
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
