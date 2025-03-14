<?php

namespace App\Modules\Personnel\Enums;

use App\Enums\Contracts\HasExtensions;
use App\Enums\Contracts\HasPlainValues;
use App\Enums\Contracts\HasTitle;
use App\Enums\Traits\WithExtensions;
use App\Enums\Traits\WithPlainValues;

enum TimeSheetType: string implements HasTitle, HasPlainValues, HasExtensions
{
    use WithPlainValues;
    use WithExtensions;

    case WORKING = 'WORKING';
    case DAYOFF = 'DAYOFF';
    case VACATION = 'VACATION';
    case WORKING_OFF = 'WORKING_OFF';
    case MISSION = 'MISSION';
    case TRAINING = 'TRAINING';
    case EDUCATIONAL = 'EDUCATIONAL';
    case SICK = 'SICK';
    case UNPAID_SICK = 'UNPAID_SICK';

    public function getTitle(): string
    {
        return match ($this) {
            TimeSheetType::WORKING => 'Явка (рабочий день)',
            TimeSheetType::DAYOFF => 'Выходной',
            TimeSheetType::VACATION => 'Отпуск',
            TimeSheetType::WORKING_OFF => 'Явка в выходной день (отработка)',
            TimeSheetType::MISSION => 'Командировка',
            TimeSheetType::TRAINING => 'Повышение квалификации',
            TimeSheetType::EDUCATIONAL => 'Учебный отпуск с вызовом из образовательного учреждения',
            TimeSheetType::SICK => 'Больничный с больничным листом',
            TimeSheetType::UNPAID_SICK => 'Неоплачиваемый больничный без больничного листа',
        };
    }

    public function getSymbol(): string
    {
        return match ($this) {
            TimeSheetType::WORKING => 'Я',
            TimeSheetType::DAYOFF => 'В',
            TimeSheetType::VACATION => 'ОТ',
            TimeSheetType::WORKING_OFF => 'РП',
            TimeSheetType::MISSION => 'К',
            TimeSheetType::TRAINING => 'ПК',
            TimeSheetType::EDUCATIONAL => 'У',
            TimeSheetType::SICK => 'Б',
            TimeSheetType::UNPAID_SICK => 'Т',
        };
    }

    /**
     * @return array|array[]
     */
    public static function list(): array
    {
        return array_map(function (TimeSheetType $enum) {
            return [
                'value' => $enum->value,
                'title' => $enum->getTitle(),
                'symbol' => $enum->getSymbol(),
            ];
        }, static::cases());
    }
}
