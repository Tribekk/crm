<?php

declare(strict_types=1);

namespace App\Service\Act\Documents;

use App\Enums\TaxSystemEnum;
use App\Helpers\WordFormatters;
use App\Models\AgentUser;

class ActDocumentHelper
{
    /**
     * Получить директорию для сохранения документа
     *
     * @param AgentUser $agentUser
     *
     * @return string
     */
    public static function getDirectory(AgentUser $agentUser): string
    {
        return "agents/{$agentUser->id}";
    }

    /**
     * Получить путь для сохранения документа
     *
     * @param AgentUser $agentUser
     * @param String    $filename
     *
     * @return string
     */
    public static function getPathByFilename(AgentUser $agentUser, String $filename): string
    {
        return self::getDirectory($agentUser) . '/' . $filename;
    }

    /**
     * @param AgentUser $agentUser
     * @param float     $totalFinalReward
     *
     * @return float
     */
    public static function calculateTotalFinalRewardTax(AgentUser $agentUser, float $totalFinalReward): float
    {
        $taxSystem = TaxSystemEnum::from($agentUser->taxation_system);
        if ($taxSystem->equals(TaxSystemEnum::OSN())) {
            return $totalFinalReward / 120 * 20;
        }
        return 0;
    }
}
