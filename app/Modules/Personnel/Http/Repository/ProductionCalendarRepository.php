<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Models\ProductionCalendar;
use App\Repository\BaseAbstract;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductionCalendarRepository extends BaseAbstract
{
    public function __construct(ProductionCalendar $productionCalendar)
    {
        parent::__construct($productionCalendar);
    }

    /**
     * @param int $year
     *
     * @return Collection
     */
    public function getByYear(int $year): Collection
    {
        return collect(
            DB::select("SELECT * FROM personnel_production_calendar  WHERE date_part('year', date) = :year;", [
                'year' => $year
            ])
        );
    }
}
