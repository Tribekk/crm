<?php

namespace App\Modules\Crm\Modules\Bid\Events;

use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Deal\Events\AbstractEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\SerializesModels;

/**
 * Class BidStatusCreated
 *
 * @package App\Modules\Crm\Modules\Bid\Events
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidStatusCreated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function __construct(
        public EventableInterface|Model $eventable,
        public string                   $userId,
        private int                     $bidId,
        private string                  $link,
        private string                  $bank,
        private int|null                $beforeStatus,
        private int                     $status
    )
    {
        parent::__construct($eventable, $userId);
    }

    public function getSlug(): string
    {
        return 'bid-status-change';
    }

    public function getContent(): array
    {
        return [
            'bidId' => $this->bidId,
            'link' => $this->link,
            'bank' => $this->bank,
            'status_before' => $this->beforeStatus,
            'status' => $this->status,
        ];
    }
}
