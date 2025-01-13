<?php

namespace App\Modules\Analytics\Repository\Desktop;

use Illuminate\Support\Facades\DB;

class TaskTypesRepository
{
    /**
     * @return array
     */
    public function analytics(): array
    {
        $select = "WITH stat as (SELECT type_id, count(*) FROM tasks
WHERE status = 'EXECUTING'
GROUP BY type_id)
SELECT
    stat.type_id,
    task_types.title,
    stat.count
FROM stat
JOIN task_types ON task_types.id = stat.type_id";

        return DB::select($select);
    }
}
