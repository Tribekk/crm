<?php

namespace App\Modules\Personnel\Http\Repository;

use App\Modules\Personnel\Enums\ProductionCalendarType;
use App\Modules\Personnel\Models\ProductionCalendar;
use App\Repository\BaseAbstract;
use Carbon\Carbon;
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
            DB::select("SELECT * FROM personnel_production_calendar  WHERE date_part('year', date) = :year", [
                'year' => $year
            ])
        );
    }

    /**
     * @param Carbon $day
     *
     * @return ProductionCalendarType
     */
    public function getTypeByDay(Carbon $day): ProductionCalendarType
    {
        $item = collect(
            DB::select("SELECT * FROM personnel_production_calendar WHERE date = :date", [
                'date' => $day->format('Y-m-d')
            ])
        )->first();
        if (!$item) {
            return ProductionCalendarType::WORKING;
        }
        return ProductionCalendarType::from($item->type);
    }
}
