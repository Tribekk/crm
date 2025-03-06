<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Models\User;
use App\Modules\Personnel\Models\Vacation;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class VacationRepository extends BaseAbstract
{
    public function __construct(Vacation $vacation)
    {
        parent::__construct($vacation);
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
            DB::select("SELECT * FROM personnel_vacations
                JOIN users ON users.id = personnel_vacations.user_id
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
     * @param string $userId
     * @param Carbon $date
     *
     * @return void
     */
    public function addVacationDate(string $userId, Carbon $date): void
    {
        Vacation::updateOrCreate([
            'date' => $date,
            'user_id' => $userId,
        ], [
            'date' => $date,
            'user_id' => $userId,
        ]);
    }

    /**
     * @param string $userId
     * @param Carbon $date
     *
     * @return void
     */
    public function removeVacationDate(string $userId, Carbon $date): void
    {
        Vacation::whereDate('date', $date)->where('user_id', $userId)->delete();
    }
}
