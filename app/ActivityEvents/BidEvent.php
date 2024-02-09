<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use App\Models\Bids\Bid;
use App\Notifications\Events\ChangeBidStatusNotification;
use Modules\BidLogger\BidLog;
use Illuminate\Support\Facades\Auth;

/**
 * Class BidEvent
 *
 * @package App\ActivityEvents
 */
class BidEvent
{
    /**
     * @param Bid $bid
     * @param     $newStatus
     */
    public static function changeStatus(Bid $bid, $newStatus): void
    {
        BidLog::log($bid->id, 'Смена статуса', ['old' => $bid->status, 'new' => $newStatus]);
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->withProperty('old', ['status' => $bid->status])
            ->withProperty('attributes', ['status' => $newStatus])
            ->event('change-status')
            ->log('Смена статуса');
    }

    /**
     * @param Bid $bid
     */
    public static function openBid(Bid $bid): void
    {
        BidLog::log($bid->id, 'Открытие заявки');
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->event('open-bid')
            ->log('Открытие заявки');
    }

    /**
     * @param Bid $bid
     */
    public static function saveBid(Bid $bid): void
    {
        BidLog::log($bid->id, 'Редактирование заявки');
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->event('edit-bid')
            ->log('Редактирование заявки');
    }
}
