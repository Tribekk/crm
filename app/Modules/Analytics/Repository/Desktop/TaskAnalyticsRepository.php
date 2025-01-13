<?php

namespace App\Modules\Analytics\Repository\Desktop;

use Illuminate\Support\Facades\DB;

class TaskAnalyticsRepository
{
    /**
     * @return array
     */
    public function analytics(): array
    {
        $select = "WITH stat as (SELECT responsible_id, responsible_curator_id, count(*) FROM tasks
            WHERE status = 'EXECUTING'
            GROUP BY responsible_id, responsible_curator_id)
            SELECT
                stat.responsible_id,
                responsibles.fio as responsibles_fio,
                stat.responsible_curator_id,
                curators.fio as responsible_curator_fio,
                stat.count
            FROM stat
            JOIN users as responsibles ON responsibles.id = stat.responsible_id
            LEFT JOIN users as curators ON curators.id = stat.responsible_curator_id";

        return DB::select($select);
    }
}
