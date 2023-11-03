<?php

namespace App\Service\Bid\StatusNotificator\Factories\Immediate;

use App\Enums\BidStatusEnum;
use App\Models\Bid;
use App\Notifications\Mail\BidMailMessage;
use App\Notifications\Traits\MailConfigable;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\BankDeclinedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\PassedToBankMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ProposalSentMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReleasedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReturnedToReworkMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReviewMessage;
use ClassTransformer\Exceptions\ClassNotFoundException;

class MailMessageFactory
{
    use MailConfigable;

    public function __construct(
        protected Bid $bid,
    )
    {
    }

    /**
     * @return ?BidMailMessage
     * @throws ClassNotFoundException
     * @throws \ReflectionException
     */
    public function get(): ?BidMailMessage
    {
        return match ($this->bid->status) {
            BidStatusEnum::PASSED_TO_BANK => new PassedToBankMessage($this->bid),
            BidStatusEnum::REVIEW => new ReviewMessage($this->bid),
            BidStatusEnum::RETURNED_TO_REWORK => new ReturnedToReworkMessage($this->bid),
            BidStatusEnum::BANK_DECLINED => new BankDeclinedMessage($this->bid),
            BidStatusEnum::PROPOSAL_SENT => new ProposalSentMessage($this->bid),
            BidStatusEnum::RELEASED => new ReleasedMessage($this->bid),
            default => null,
        };
    }

}
