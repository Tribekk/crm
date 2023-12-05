<?php

namespace App\Service\Bid\StatusNotificator\Factories\Immediate;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Service\Bid\StatusNotificator\Messages\Push\BaseMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\BankDeclinedMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\PassedToBankMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\ProposalSentMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\ReleasedMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\ReturnedToReworkMessage;
use App\Service\Bid\StatusNotificator\Messages\Push\Immediate\ReviewMessage;

class PushMessageFactory
{

    public function __construct(
        protected Bid $bid,
    )
    {
    }

    public function get(): ?BaseMessage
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
