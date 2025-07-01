<?php

namespace App\Modules\Crm\Modules\Bid\Events;

use App\Enums\CrmEventEnum;
use App\Modules\Crm\Modules\Base\Contracts\EventableInterface;
use App\Modules\Crm\Modules\Deal\Events\AbstractEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Queue\SerializesModels;

/**
 * Class BidCreated
 *
 * @package App\Modules\Crm\Modules\Bid\Events
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class BidCreated extends AbstractEvent
{
    use Queueable, SerializesModels;

    public function __construct(
        public EventableInterface|Model $eventable,
        public string                   $userId,
        private int                     $bidId,
        private string                  $link
    )
    {
        parent::__construct($eventable, $userId);
    }

    public function getSlug(): string
    {
        return CrmEventEnum::BID_CREATED->value;
    }

    public function getContent(): array
    {
        return [
            'bidId' => $this->bidId,
            'link' => $this->link,
        ];
    }
}
