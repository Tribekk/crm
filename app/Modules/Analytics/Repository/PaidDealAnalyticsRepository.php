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
       (crm_deals.exec_sum + crm_deals.credit_sum)::float as sum,
       crm_deal_commissions.rate::float, -- Тариф на банк/портал
       crm_deal_commissions.commission::float, -- Сумма комиссионного вознаграждения
       crm_deals.source_type,
       agent.fio as agent_fio, -- ФИО Агента
       crm_deals.client_type,
       crm_deal_agents.commission::float as agent_commission, -- Комиссионное вознаграждение агента/клиента
       crm_deal_agents.payment_status, -- Статус оплаты агенту/клиенту
       crm_deal_commissions.income::float as income, -- Доход ФКЦ (комиссия минус комиссия агентов)
       managers.fio as manager_fio,
       crm_deal_commissions.income_manager, -- ЗП Менеджера
       leader.fio as leader_fio, -- ФИО Руководителя
       crm_deal_commissions.income_leader, -- ЗП РОП
       crm_deal_commissions.net_income::float as company_income -- Доходы компании (income - income_manager - income_leader)
FROM crm_deals
         JOIN crm_companies ON crm_companies.id = crm_deals.company_id
         JOIN entities ON entities.id = crm_companies.entity_id
         JOIN users as managers ON managers.id = crm_deals.manager_user_id
         LEFT JOIN crm_deal_commissions ON crm_deal_commissions.deal_id = crm_deals.id
         LEFT JOIN departments ON departments.id = managers.department_id
         LEFT JOIN users as leader ON leader.id = departments.leader_user_id
         LEFT JOIN crm_deal_agents ON crm_deal_agents.deal_id = crm_deals.id
         LEFT JOIN users as agent ON agent.id = crm_deal_agents.agent_id
WHERE crm_deals.state = 'PAID'
  AND crm_deal_commissions.budget_payment_status = 'PAID'
  AND crm_deals.paid_for >= :from
  AND crm_deals.paid_for <= :to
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
