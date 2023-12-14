<?php

declare(strict_types=1);

namespace App\ActivityEvents;

use App\Models\Bids\Bid;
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
     */
    public static function changeBankEvent(Bid $bid): void
    {
        BidLog::log($bid->id, 'Смена банка', ['old' => $bid->getOriginal('bank_slug'), 'new' => $bid->bank_slug]);
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->withProperty('old', ['bank_slug' => $bid->getOriginal('bank_slug')])
            ->withProperty('attributes', ['bank_slug' => $bid->bank_slug])
            ->event('change-bank')
            ->log('Смена банка');
    }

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
     * @param string $bank
     */
    public static function repeatCreation(Bid $bid, string $bank): void
    {
        BidLog::log($bid->id, 'Повторная подача в банк', ['bank' => $bank]);
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->withProperty('bank', $bank)
            ->event('repeat-creation-bid')
            ->log('Повторная подача в банк');
    }

    /**
     * @param Bid $bid
     * @param string $docName
     */
    public static function downloadDocument(Bid $bid, string $docName): void
    {
        BidLog::log($bid->id, 'Скачивание документа - ' . $docName, ['doc_name' => $docName]);
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->withProperty('doc_name', $docName)
            ->event('download-bid-document')
            ->log('Скачивание документа - ' . $docName);
    }

    /**
     * Удаление заявки
     *
     * @param Bid $bid
     *
     * @return void
     */
    public static function removeBid(Bid $bid): void
    {
        BidLog::log($bid->id, 'Удаление заявки');
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->event('remove-bid')
            ->log('Удаление заявки');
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

    /**
     * @param array $filter
     *
     * @return void
     */
    public static function downloadExcel(array $filter): void
    {
        activity()
            ->causedBy(Auth::user())
            ->event('download-excel-bids')
            ->withProperty('attributes', ['filter' => $filter])
            ->log('Скачивание excel списка заявок');
    }

    /**
     * @param Bid    $bid
     * @param string $description
     * @param string $event
     */
    public static function anyAction(Bid $bid, string $description = 'Редактирование заявки', string $event = 'any-action-bid'): void
    {
        BidLog::log($bid->id, $description);
        activity()
            ->causedBy(Auth::user())
            ->performedOn($bid)
            ->event($event)
            ->log($description);
    }
}
