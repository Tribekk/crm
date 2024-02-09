<?php

namespace App\Service\Bid\StatusNotificator\Factories\Immediate;

use App\Enums\BidStatusEnum;
use App\Models\Bids\Bid;
use App\Notifications\Mail\BidMailMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\BankDeclinedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ClientDeclinedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\DraftMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\MatchingMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\PassedToBankMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ProposalAcceptedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ProposalPreparationMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ProposalSentMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReleasedMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReturnedToReworkMessage;
use App\Service\Bid\StatusNotificator\Messages\Mail\Immediate\ReviewMessage;

class MailMessageFactory
{

    public function __construct(
        protected Bid $bid,
        protected array $attr = [],
    )
    {
    }

    /**
     * @return ?BidMailMessage
     */
    public function get(): ?BidMailMessage
    {
        return match ($this->bid->status) {
            BidStatusEnum::DRAFT => new DraftMessage($this->bid, $this->attr),
            BidStatusEnum::PASSED_TO_BANK => new PassedToBankMessage($this->bid, $this->attr),
            BidStatusEnum::REVIEW => new ReviewMessage($this->bid, $this->attr),
            BidStatusEnum::PROPOSAL_PREPARATION => new ProposalPreparationMessage($this->bid, $this->attr),
            BidStatusEnum::PROPOSAL_SENT => new ProposalSentMessage($this->bid, $this->attr),
            BidStatusEnum::PROPOSAL_ACCEPTED => new ProposalAcceptedMessage($this->bid, $this->attr),
            BidStatusEnum::RELEASED => new ReleasedMessage($this->bid, $this->attr),
            BidStatusEnum::RETURNED_TO_REWORK => new ReturnedToReworkMessage($this->bid, $this->attr),
            BidStatusEnum::BANK_DECLINED => new BankDeclinedMessage($this->bid, $this->attr),
            BidStatusEnum::CLIENT_DECLINED => new ClientDeclinedMessage($this->bid, $this->attr),
            BidStatusEnum::MATCHING => new MatchingMessage($this->bid, $this->attr),
            default => null,
        };
    }

}
