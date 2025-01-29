<?php

declare(strict_types=1);

namespace App\BPMS\Bid;

use App\Enums\Bid\BidStateEnum;
use App\Enums\Project\BidConsiderationEnum;
use App\Enums\Project\QuestionnaireBidModeEnum;

/**
 * Class BidBpmGateway
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
final class BidBpmGateway
{
    public function __construct(
        private readonly BidStateEnum $state
    )
    {
    }

    public function next()
    {
        if ($this->state === BidStateEnum::CREATED) {
            // Если локальное рассмотрение заявки
            if (config('project.bid.consideration') === BidConsiderationEnum::LOCAL->value) {
                // Если есть банки для выбора
                if (!empty(config('project.bid.banks'))) {
                    return BidStateEnum::SELECT_BANK;
                }
                // Если есть банки для выбора
                if (config('project.bid.createMode') === QuestionnaireBidModeEnum::LITE->value) {
                    return BidStateEnum::CONSIDERATION;
                }
                return BidStateEnum::QUESTIONNAIRE;
            }
            // Если не локально, то отправляем на юфин
            return BidStateEnum::SELECT_BANK;
        }

        return BidStateEnum::BLOCKED;
    }
}
