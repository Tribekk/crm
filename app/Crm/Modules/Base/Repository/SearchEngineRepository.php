<?php

namespace App\Crm\Modules\Base\Repository;

use App\Crm\Models\CrmDeal;
use Illuminate\Support\Collection;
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
        return DB::select("SELECT * FROM (
        (SELECT
        crm_deals.id,
        crm_deals.title,
        crm_deals.state,
        entities.short_name as description,
        'deal' as type,
        0 as priority,
        crm_deals.created_at
    FROM crm_deals
    LEFT JOIN crm_companies ON crm_companies.id = crm_deals.company_id
    LEFT JOIN entities ON entities.id = crm_companies.entity_id
    WHERE crm_deals.title ILIKE :isearch
        OR entities.full_name ILIKE :isearch
        OR entities.short_name ILIKE :isearch
        OR entities.inn ILIKE :isearch
        OR entities.kpp ILIKE :isearch
        OR entities.ogrn ILIKE :isearch
        OR crm_deals.id::text = :search
        OR crm_companies.id::text = :search
    ORDER BY crm_deals.created_at DESC
    LIMIT :limit OFFSET :offset)

    UNION

    (SELECT
        crm_companies.id,
        entities.short_name as title,
        NULL as state,
        CASE
            WHEN entities.kpp IS NOT NULL THEN CONCAT('ИНН/КПП ', entities.inn, '/', entities.kpp)
            ELSE CONCAT('ИНН ', entities.inn)
        END as description,
        'company' as type,
        1 as priority,
        crm_companies.created_at
    FROM crm_companies
    LEFT JOIN entities ON entities.id = crm_companies.entity_id
    WHERE entities.full_name ILIKE :isearch
       OR entities.short_name ILIKE :isearch
       OR entities.inn ILIKE :isearch
       OR entities.kpp ILIKE :isearch
       OR entities.ogrn ILIKE :isearch
       OR crm_companies.id::text = ':search'
    ORDER BY crm_companies.created_at DESC
    LIMIT :limit OFFSET :offset)

    UNION

    (SELECT
        tasks.id,
        tasks.title,
        tasks.status as state,
        tasks.message as description,
        'task' as type,
        2 as priority,
        tasks.created_at
    FROM tasks
    LEFT JOIN crm_deals ON crm_deals.id = tasks.taskable_id AND tasks.taskable_type = 'App\Crm\Models\CrmDeal'
    LEFT JOIN crm_companies ON crm_companies.id = crm_deals.company_id
    LEFT JOIN entities ON entities.id = crm_companies.entity_id
    LEFT JOIN crm_comments ON crm_comments.commentable_id = tasks.id AND crm_comments.commentable_type = 'App\Modules\Tasks\Models\Task'
    WHERE crm_deals.title ILIKE :isearch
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
       OR crm_comments.message ILIKE :isearch
    ORDER BY tasks.created_at DESC
    LIMIT :limit OFFSET :offset)

    UNION

    (SELECT
        crm_deals.id,
        crm_comments.message as title,
        NULL as state,
        CONCAT(users.fio, ' для сделки \"', crm_deals.title, '\"') as description,
        'comment' AS type,
        3 as priority,
        crm_comments.created_at
    FROM crm_comments
    JOIN crm_deals ON crm_deals.id = crm_comments.commentable_id AND crm_comments.commentable_type = 'App\Crm\Models\CrmDeal'
    JOIN users ON users.id = crm_comments.user_id
    WHERE crm_comments.message ILIKE :isearch
       OR crm_comments.id::text = ':search'
    ORDER BY crm_comments.created_at DESC
    LIMIT :limit OFFSET :offset)) as list ORDER BY priority", [
            'isearch' => "%$search%",
            'search' => $search,
            'limit' => $limit,
            'offset' => ($page - 1) * $limit
        ]);
    }
}
