<?php

declare(strict_types=1);

namespace App\Service\Act\Documents;

use App\Enums\TaxSystemEnum;
use App\Models\Acts\Act;
use App\Models\AgentUser;

/**
 * Class ActDocumentHelper
 *
 * @package App\Service\Act\Documents
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class ActDocumentHelper
{
    /**
     * Название для акта
     *
     * @param Act $act
     *
     * @return string
     */
    public static function getTitle(Act $act): string
    {
        return strtr(
            'Акт за %date (%name)', [
            '%name' => $act->agent->fio,
            '%date' => $act->date->translatedFormat('F Y')
        ]);
    }

    /**
     * Название файла акта на диске
     *
     * @param Act    $act
     * @param string $extension
     *
     * @return string
     */
    public static function getFileName(Act $act, string $extension): string
    {
        return self::getTitle($act) . '.' . $extension;
    }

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
    public static function getPathByFilename(AgentUser $agentUser, string $filename): string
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
