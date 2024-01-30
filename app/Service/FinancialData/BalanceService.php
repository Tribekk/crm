<?php

namespace App\Service\FinancialData;

use App\Source\GIRBO\GIRBOFacade;
use Illuminate\Support\Facades\Log;
use App\Service\FinancialData\DTO\BalanceDTO;
use Psr\SimpleCache\InvalidArgumentException;

/**
 * Class BalanceFactory
 *
 * @package App\Service\FinancialData\Balance
 */
class BalanceService
{
    /**
     * Получить баланс за год
     *
     * @param string $inn
     * @param int $year
     *
     * @return null|BalanceDTO
     * @throws InvalidArgumentException
     */
    public static function getBalance(string $inn, int $year): ?BalanceDTO
    {
        if (config('nalog-ru.url')) {
            $balance = GIRBOFacade::init($inn)->getBalance($year);
            if (!empty($balance)) {
                return $balance;
            }
            Log::debug("ГИР БО (ИНН $inn) не смог вернуть балансы");
        }
        // return KonturSource::getBalance($inn, $year);
        return null;
    }

    /**
     * Получить баланс за последний доступный год
     *
     * @param string $inn
     *
     * @return null|BalanceDTO
     */
    public static function getLastBalance(string $inn): ?BalanceDTO
    {
        if (config('nalog-ru.url')) {
            $balance = GIRBOFacade::init($inn)->getLastBalance();
            if (!empty($balance)) {
                return $balance;
            }
            Log::debug("ГИР БО (ИНН $inn) не смог вернуть балансы");
        }
        // return KonturSource::getLastBalance($inn);
        return null;
    }
}
