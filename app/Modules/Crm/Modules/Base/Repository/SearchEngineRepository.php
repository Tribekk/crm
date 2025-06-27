<?php

namespace App\Modules\Crm\Modules\Base\Repository;

use App\Helper\FormatterHelper;
use App\Helper\Helper;
use App\Modules\Crm\Models\CrmDeal;
use Illuminate\Support\Facades\DB;

class SearchEngineRepository extends AbstractRepository
{
    public function getModelClass(): string
    {
        return CrmDeal::class;
    }

    /**
     * @param string   $search
     * @param int|null $limit
     * @param int|null $page
     *
     * @return array
     */
    public function search(string $search, ?int $limit = null, ?int $page = null): array
    {
        $limit = $limit ?? 10;
        $page = $page ?? 1;
        $phone = Helper::preparePhone($search);
        return DB::select("SELECT * FROM (
                (SELECT
                crm_deals.id,
                crm_deals.title,
                crm_states.name as state,
                crm_states.title as state_title,
                crm_states.color as color,
                entities.short_name as description,
                (
                    SELECT message
                    FROM crm_comments
                    WHERE crm_comments.commentable_id = crm_deals.id AND crm_comments.commentable_type = 'App\Modules\Crm\Models\CrmDeal'
                    ORDER BY crm_deals.created_at DESC
                    LIMIT 1
                ) as comment,
                users.fio as user_fio,
                'deal' as type,
                0 as priority,
                crm_deals.created_at
            FROM crm_deals
            JOIN users ON users.id = crm_deals.manager_user_id
            JOIN crm_states ON crm_states.id = crm_deals.state_id
            LEFT JOIN crm_companies ON crm_companies.id = crm_deals.company_id
            LEFT JOIN entities ON entities.id = crm_companies.entity_id
            LEFT JOIN contacts as deal_contacts
                ON deal_contacts.contactable_id = crm_deals.id
                       AND deal_contacts.contactable_type = 'App\Modules\Crm\Models\CrmDeal'
            LEFT JOIN contacts as entity_contacts
                ON entity_contacts.contactable_id = entities.id
                       AND entity_contacts.contactable_type = 'App\Modules\Crm\Models\CrmEntity'
            WHERE (crm_deals.title ILIKE :isearch
                OR entities.full_name ILIKE :isearch
                OR entities.short_name ILIKE :isearch
                OR entities.inn ILIKE :isearch
                OR entities.kpp ILIKE :isearch
                OR entities.ogrn ILIKE :isearch
                OR crm_deals.id::text = :search
                OR crm_companies.id::text = :search
                OR deal_contacts.phone ILIKE :phone
                OR deal_contacts.email ILIKE :isearch
                OR entity_contacts.phone ILIKE :phone
                OR entity_contacts.email ILIKE :isearch)
                AND crm_deals.deleted_at IS NULL
            ORDER BY crm_deals.created_at DESC
            LIMIT :limit OFFSET :offset)

            UNION

            (SELECT
                crm_companies.id,
                entities.short_name as title,
                NULL as state,
                NULL as state_title,
                NULL as color,
                CASE
                    WHEN entities.kpp IS NOT NULL THEN CONCAT('ИНН/КПП ', entities.inn, '/', entities.kpp)
                    ELSE CONCAT('ИНН ', entities.inn)
                END as description,
                NULL as comment,
                users.fio as user_fio,
                'company' as type,
                1 as priority,
                crm_companies.created_at
            FROM crm_companies
            JOIN users ON users.id = crm_companies.responsible_user_id
            LEFT JOIN entities ON entities.id = crm_companies.entity_id
            LEFT JOIN contacts as entity_contacts
                ON entity_contacts.contactable_id = entities.id
                       AND entity_contacts.contactable_type = 'App\Modules\Crm\Models\CrmEntity'
            WHERE entities.full_name ILIKE :isearch
               OR entities.short_name ILIKE :isearch
               OR entities.inn ILIKE :isearch
               OR entities.kpp ILIKE :isearch
               OR entities.ogrn ILIKE :isearch
               OR crm_companies.id::text = :search
               OR entity_contacts.phone ILIKE :phone
               OR entity_contacts.email ILIKE :isearch
            ORDER BY crm_companies.created_at DESC
            LIMIT :limit OFFSET :offset)

            UNION

            (SELECT
                tasks.id,
                tasks.title,
                tasks.status as state,
                NULL as state_title,
                NULL as color,
                tasks.message as description,
                NULL as comment,
                users.fio as user_fio,
                'task' as type,
                2 as priority,
                tasks.created_at
            FROM tasks
            JOIN users ON users.id = tasks.responsible_id
            LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id AND tasks.taskable_type = 'App\Modules\Crm\Models\CrmDeal'
            LEFT JOIN crm_companies ON crm_companies.id = crm_deals.company_id
            LEFT JOIN entities ON entities.id = crm_companies.entity_id
            LEFT JOIN crm_comments ON crm_comments.commentable_id = tasks.id AND crm_comments.commentable_type = 'App\Modules\Tasks\Models\Task'
            WHERE tasks.status != 'FINISHED'
               AND (crm_deals.title ILIKE :isearch
               OR entities.full_name ILIKE :isearch
               OR entities.short_name ILIKE :isearch
               OR entities.inn ILIKE :isearch
               OR entities.kpp ILIKE :isearch
               OR entities.ogrn ILIKE :isearch
               OR crm_deals.id::text = ':search'
               OR crm_companies.id::text = ':search'
               OR tasks.id::text = ':search'
               OR tasks.title ILIKE :isearch
               OR tasks.message ILIKE :isearch
               OR crm_comments.message ILIKE :isearch)
            ORDER BY tasks.created_at DESC
            LIMIT :limit OFFSET :offset)) as list ORDER BY priority", [
            'isearch' => "%$search%",
            'search' => $search,
            'phone' => "%$phone%",
            'limit' => $limit,
            'offset' => ($page - 1) * $limit
        ]);
    }
}
