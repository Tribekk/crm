<?php

namespace App\Service\Bid\StatusNotificator\Factories\Delayed;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Models\DelayedNotification;
use App\Notifications\Mail\BidMailMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Delayed\DraftMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Delayed\ProposalSentMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Delayed\ReturnedToReworkMessage;
use App\Source\PartnerIntegration\YoRobot\Exception\AuthException;
use ClassTransformer\Exceptions\ClassNotFoundException;

class MailMessageFactory
{

    public function __construct(
        private DelayedNotification $delayedNotification
    )
    {
    }

    /**
     * @return ?BidMailMessage
     * @throws ClassNotFoundException
     * @throws AuthException
     * @throws \ReflectionException
     */
    public function get(): ?BidMailMessage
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
