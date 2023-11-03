<?php

namespace App\Service\Bid\StatusNotificator\Factories\Delayed;


use App\Models\DelayedNotification;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Delayed\DraftMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Delayed\ProposalSentMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Delayed\ReturnedToReworkMessage;
use App\Enums\BidStatusEnum;

class PushMessageFactory
{

    public function __construct(
        private DelayedNotification $delayedNotification
    )
    {
    }

    public function get(): ?BaseMessage
    {
        $status = (int)$this->delayedNotification->notifiable_status;

        return match ($status) {
            BidStatusEnum::DRAFT => new DraftMessage($this->delayedNotification),
            BidStatusEnum::RETURNED_TO_REWORK => new ReturnedToReworkMessage($this->delayedNotification),
            BidStatusEnum::PROPOSAL_SENT => new ProposalSentMessage($this->delayedNotification),
            default => null,
        };
    }


}
