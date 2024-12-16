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
       crm_deals.issued_bank,
       crm_deals.issued_portal,
       crm_deals.profile_type,
       (crm_deals.exec_sum + crm_deals.credit_sum)::float  as sum,
       crm_deals.rate::float,
       crm_deals.commission::float,
       crm_deals.source_type,
       'Иванов Иван'                                as agent_fio, -- ФИО Агента
       crm_deals.client_type,
       1000                                         as manager_commission, -- Комиссионное вознаграждение агента/клиента
       'ОПЛАЧЕН'                                    as paid_state, -- Статус оплаты агенту/клиенту
       crm_deals.income::float,
       managers.fio                                 as manager_fio,
       1000                                         as manager_income, -- ЗП Менеджера
       'Иванов Иван'                                as leader_fio, -- ФИО Руководителя
       1000                                         as leader_income, -- ЗП РОП
       crm_deals.company_income::float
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
