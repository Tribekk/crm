<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Models\TimeSheet;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TimeSheetRepository extends BaseAbstract
{
    public function __construct(TimeSheet $timeSheet)
    {
        parent::__construct($timeSheet);
    }

    /**
     * @param int $year
     * @param int $month
     *
     * @return Collection
     */
    public function getByYearAndMonth(int $year, int $month): Collection
    {
        return collect(
            DB::select("SELECT personnel_timesheet.* FROM personnel_timesheet
                JOIN users ON users.id = personnel_timesheet.user_id
                JOIN departments ON departments.id = users.department_id
                WHERE date_part('year', date) = :year AND date_part('month', date) = :month",
                [
                    'year' => $year,
                    'month' => $month,
                ]
            )
        );
    }

    /**
     * @param int $year
     * @param int $month
     *
     * @return Collection
     */
    public function getByYearAndMonthAndType(int $year, int $month, string $type): Collection
    {
        return collect(
            DB::select("SELECT * FROM personnel_timesheet
                JOIN users ON users.id = personnel_timesheet.user_id
                JOIN departments ON departments.id = users.department_id
                WHERE date_part('year', date) = :year
                  AND date_part('month', date) = :month
                  AND personnel_timesheet.type = :type",
                [
                    'year' => $year,
                    'month' => $month,
                    'type' => $type
                ]
            )
        );
    }

    /**
     * @param string   $userId
     * @param Carbon   $date
     * @param string   $type
     * @param int|null $hours
     *
     * @return void
     */
    public function update(string $userId, Carbon $date, string $type, int|null $hours): void
    {
        TimeSheet::updateOrCreate([
            'date' => $date,
            'user_id' => $userId,
        ], [
            'date' => $date,
            'user_id' => $userId,
            'type' => $type,
            'hours' => $hours,
        ]);
    }

    /**
     * @param string $userId
     * @param Carbon $date
     * @param string $type
     *
     * @return void
     */
    public function remove(string $userId, Carbon $date, string $type): void
    {
        /** @var TimeSheet $item */
        $item = TimeSheet::whereDate('date', $date)->where('user_id', $userId)->first();
        if ($item && $item->type->value === $type) {
            $item->delete();
        }
    }
}
