<?php

namespace App\Service\FinancialData;

use Carbon\Carbon;
use App\Source\GIRBO\GIRBOFacade;
use Illuminate\Support\Facades\Log;
use App\Source\Kontur\KonturSource;
use Illuminate\Support\Facades\Cache;
use ClassTransformer\ClassTransformer;
use App\Service\FinancialData\DTO\BalanceDTO;

/**
 * Class BalanceFactory
 *
 * @package App\Service\FinancialData\Balance
 */
class BalanceService
{
    /** @var int */
    private const REQUEST_TIMEOUT = 10;
    
    /** @var int */
    private const REQUEST_DELAY = 5;
    
    /** @var int */
    private const REQUEST_COUNT = 5;
    
    /**
     * Получить баланс за год
     *
     * @param string $inn
     * @param int $year
     *
     * @return null|\App\Service\FinancialData\DTO\BalanceDTO
     * @throws \Psr\SimpleCache\InvalidArgumentException
     */
    public static function getBalance(string $inn, int $year): ?BalanceDTO
    {
        if (config('nalog-ru.enabled')) {
            $balance = GIRBOFacade::init($inn)->getBalance($year);
            self::setRequestTime();
            if (!empty($balance)) {
                return $balance;
            }
            Log::debug("ГИР БО (ИНН $inn) не смог вернуть балансы");
        }
        //return KonturSource::getBalance($inn, $year);
        return null;
    }
    
    /**
     * Получить баланс за последний доступный год
     *
     * @param string $inn
     *
     * @return null|\App\Service\FinancialData\DTO\BalanceDTO
     */
    public static function getLastBalance(string $inn): ?BalanceDTO
    {
        if (config('nalog-ru.enabled')) {
            $balance = GIRBOFacade::init($inn)->getLastBalance();
            self::setRequestTime();
            if (!empty($balance)) {
                return $balance;
            }
            Log::debug("ГИР БО (ИНН $inn) не смог вернуть балансы");
        }
        //return KonturSource::getLastBalance($inn);
        return null;
    }
    
    
    /**
     * Счетчиков запросов и время запроса
     *
     * @return void
     * @throws \Psr\SimpleCache\InvalidArgumentException
     */
    public static function setRequestTime()
    {
        $last =  Cache::store('redis')->get('nalog.ru.last') ?? null;
        $count = (!empty($last) && Carbon::now()->diffInSeconds($last) >= self::REQUEST_DELAY) ? 0
            : ((Cache::store('redis')->get('nalog.ru.count') ?? 0) + 1);
        Cache::store('redis')->set('nalog.ru.last', Carbon::now(), self::REQUEST_TIMEOUT);
        Cache::store('redis')->set('nalog.ru.count', $count, self::REQUEST_TIMEOUT);
    }
    
}
