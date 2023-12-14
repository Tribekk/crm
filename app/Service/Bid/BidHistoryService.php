<?php

declare(strict_types=1);

namespace App\Service\Bid;

use App\Http\Resources\Bid\BidHistoryResource;
use App\Models\Bids\Bid;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;
use Modules\BidLogger\BidLog;

/**
 * Class BidHistoryService
 *
 * @package App\Service\Bid
 */
class BidHistoryService
{
    private const ACTIONS = [
        'Смена статуса',
        'Удаление заявки',
        'Повторная подача в банк',
        'Заявка создана',
    ];

    /**
     * @param Bid        $bid       Заявка
     * @param array|null $actions   Действия, которые необходимо получить
     *
     * @return AnonymousResourceCollection
     */
    public function getBidHistory(Bid $bid, ?array $actions = null): AnonymousResourceCollection
    {
        $content = BidLog::getLog($bid->id) ?? '';
        $logItems = explode(PHP_EOL . PHP_EOL, $content);

        $history = new Collection();
        foreach ($logItems as $item) {
            $row = explode(' | ', $item);
            if (count($row) === 5) {
                $history->push($row);
            }
        }

        $history = $history->filter(fn($item) => in_array($item[2], self::ACTIONS));
        return BidHistoryResource::collection($history);
    }
}
