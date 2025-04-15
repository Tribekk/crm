<?php

namespace App\Modules\Analytics\Repository\Widgets;

use App\Models\User;
use App\Modules\Analytics\Dto\FilterDTO;
use App\Repository\User\UserRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TasksWithErrorsRepository extends AbstractTasksRepository
{
    protected array $scheme = [
        'count' => 0,
        'with_errors_count' => 0,
        'percent' => 0,
    ];

    /**
     * @return Collection
     */
    public function analytics(): Collection
    {
        $select = "WITH stat as (
                SELECT responsible_id,
                    responsible_curator_id,
                    COUNT(*) as count
                FROM tasks
                WHERE tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND tasks.status = 'FINISHED'
                GROUP BY responsible_id, responsible_curator_id
            ), stat_with_errors as (
                SELECT responsible_id,
                       responsible_curator_id,
                       COUNT(*) as count
                FROM tasks
                WHERE tasks.finish_date >= :from
                    AND tasks.finish_date <= :to
                    AND tasks.has_error = TRUE
                    AND tasks.status = 'FINISHED'
                GROUP BY responsible_id, responsible_curator_id
            )
            SELECT
                users.id as id,
                users.fio as fio,
                users.curator_id as curator_id,
                curators.fio as curator_fio,
                CASE WHEN stat.count IS NULL THEN 0 ELSE stat.count END as count,
                CASE WHEN stat_with_errors.count IS NULL THEN 0 ELSE stat_with_errors.count END as with_errors_count,
                CASE
                    WHEN stat.count IS NULL THEN 0
                    WHEN stat.count = 0 THEN 0
                    ELSE ROUND(((stat.count::numeric - stat_with_errors.count::numeric) / stat.count::numeric) * 100, 2)
                END as percent
            FROM users
            JOIN users as curators ON curators.id = users.curator_id
            LEFT JOIN stat_with_errors ON stat_with_errors.responsible_id = users.id AND stat_with_errors.responsible_curator_id = users.curator_id
            LEFT JOIN stat ON stat.responsible_id = users.id AND stat.responsible_curator_id = users.curator_id";

        return $this->prepare(
            DB::select($select, [
                'from' => $this->filter->getFrom(),
                'to' => $this->filter->getTo()
            ])
        );
    }

    protected function sum(array $curator): array
    {
        $count = $curator['persons']->sum('count');
        $withErrorsCount = $curator['persons']->sum('with_errors_count');
        return array_merge($curator, [
            'count' => $count,
            'with_errors_count' => $withErrorsCount,
            'percent' => empty($count) ? 0 : round((($count - $withErrorsCount) / $count) * 100),
        ]);
    }
}
