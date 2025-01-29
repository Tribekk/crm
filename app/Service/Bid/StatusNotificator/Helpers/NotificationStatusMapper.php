<?php

namespace App\Service\Bid\StatusNotificator\Helpers;

use App\Enums\BidStatusEnum;
use App\Service\Bid\StatusNotificator\DTO\NotificationDTO;

class NotificationStatusMapper
{

    /**
     * @param int $status
     *
     * @return array<NotificationDTO>
     */
    public static function getDelayedNotifications(int $status): array
    {
        return match ($status) {
            BidStatusEnum::NOT_COMPLETED => [
                NotificationDTO::inTwoHours()->asPush(),
            ],
            BidStatusEnum::DRAFT => [
                NotificationDTO::inTwoHours()->asMail()->asPush(),
            ],
            BidStatusEnum::PASSED_TO_BANK => [
                NotificationDTO::immediate()->asMail()->asPush(),
            ],
            BidStatusEnum::REVIEW => [
                NotificationDTO::immediate()->asMail()->asPush(),
            ],
            BidStatusEnum::RETURNED_TO_REWORK => [
                NotificationDTO::immediate()->asMail()->asPush(),
                NotificationDTO::inTwoHours()->asMail()->asPush(),
                NotificationDTO::inSixHours()->asMail()->asPush(),
                NotificationDTO::inTwentyFourHours()->asMail()->asPush(),
                NotificationDTO::inNineDays()->asMail()->asPush(),
            ],
            BidStatusEnum::BANK_DECLINED => [
                NotificationDTO::immediate()->asMail()->asPush(),
            ],
            BidStatusEnum::PROPOSAL_SENT => [
                NotificationDTO::immediate()->asMail()->asPush(),
                NotificationDTO::inSixHours()->asMail()->asPush(),
                NotificationDTO::inTwentyFourHours()->asMail()->asPush(),
                NotificationDTO::inThreeDays()->asMail()->asPush()->repeatable(),
                NotificationDTO::inTwentyNineDays()->asMail()->asPush(),
            ],
            BidStatusEnum::RELEASED => [
                NotificationDTO::immediate()->asMail()->asPush(),
            ],
            default => [],
        };
    }

}
