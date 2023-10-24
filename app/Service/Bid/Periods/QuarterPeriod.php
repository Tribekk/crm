<?php

namespace App\Service\Bid\Periods;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Class QuarterPeriod
 *
 * @package App\Helpers
 */
class QuarterPeriod
{
    /**
     * @param string|DateTimeInterface|null $date
     *
     * @return array{prevQuarter: array{quarter: int, year: int}, lastYear: array{quarter: int, year: int}}
     */
    public static function getQuarters(string|DateTimeInterface|null $date): array
    {
        $timestamp = Carbon::parse($date);

        $month = $timestamp->month;

        // $month <= 3
        $prevQuarter = ['quarter' => 3, 'year' => $timestamp->year - 1];
        $lastYear = ['quarter' => 4, 'year' => $timestamp->year - 2];

        if ($month === 4) {
            $prevQuarter = ['quarter' => 4, 'year' => $timestamp->year - 1];
            $lastYear = ['quarter' => 4, 'year' => $timestamp->year - 2];
        }
        if (4 < $month && $month <= 7) {
            $prevQuarter = ['quarter' => 1, 'year' => $timestamp->year];
            $lastYear = ['quarter' => 4, 'year' => $timestamp->year - 1];
        }
        if (7 < $month && $month <= 10) {
            $prevQuarter = ['quarter' => 2, 'year' => $timestamp->year];
            $lastYear = ['quarter' => 4, 'year' => $timestamp->year - 1];
        }
        if (10 < $month) {
            $prevQuarter = ['quarter' => 3, 'year' => $timestamp->year];
            $lastYear = ['quarter' => 4, 'year' => $timestamp->year - 1];
        }

        return [
            'prevQuarter' => $prevQuarter,
            'lastYear' => $lastYear,
        ];
    }
}
