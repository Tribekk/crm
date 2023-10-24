<?php

namespace App\Helpers;

class StatisticHelper
{
    /**
     * Преобразовать тип группировки в формат даты для БД
     * day, week, month, year
     *
     * @param null|string $groupType
     *
     * @return string
     */
    public static function convertGroupTypeToCharDate(?string $groupType): string
    {
        if ($groupType === 'month') {
            return 'TO_CHAR(i,\'YYYY-MM\')';
        }
        if ($groupType === 'year') {
            return 'TO_CHAR(i,\'YYYY\')';
        }
        // day
        return 'TO_CHAR(i,\'YYYY-MM-DD\')';
    }
    
    /**
     * Преобразовать тип группировки в формат даты для БД
     * day, week, month, year
     *
     * @param null|string $groupType
     *
     * @return string
     */
    public static function convertGroupTypeToDate(?string $groupType): string
    {
        if ($groupType === 'month') {
            return '\'YYYY-MM\'';
        }
        if ($groupType === 'year') {
            return '\'YYYY\'';
        }
        // day
        return '\'YYYY-MM-DD\'';
    }
}
