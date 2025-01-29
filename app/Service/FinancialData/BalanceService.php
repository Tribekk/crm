<?php

namespace App\Service\FinancialData;

use App\Models\Bids\Bid;
use App\Models\Entity\FinancialData;
use App\Service\FinancialData\DTO\BalanceDTO;
use App\Source\GIRBO\GIRBOFacade;
use Illuminate\Support\Facades\Log;
use Psr\SimpleCache\InvalidArgumentException;

/**
 * Class BalanceFactory
 *
 * @package App\Service\FinancialData\Balance
 */
class BalanceService
{
    /**
     * @param Bid $bid
     *
     * @return void
     * @throws InvalidArgumentException
     */
    public static function reloadBalance(Bid $bid): void
    {
        $periods = $bid->principal->financialDatas->map(function (FinancialData $financialData) {
            return [
                'year' => $financialData->year,
                'quarter' => $financialData->quarter,
            ];
        })->filter(fn($item) => $item['quarter'] === 4)->pluck('year')->toArray();
        foreach ($periods as $period) {
            $balance = self::getBalance($bid->principal->inn, $period);
            FinancialData::updateOrCreate([
                'entity_id' => $bid->principal->id,
                'year' => $period,
                'quarter' => 4,
            ], $balance->toArray());
        }
    }

    /**
     * Получить баланс за год
     *
     * @param string $inn
     * @param int    $year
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
        return null;
    }
}
