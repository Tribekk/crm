<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;
use BackedEnum;

enum BoardType: string implements PlainValuesInterface
{
    use EnumPlainValues;
    case ACTIVE_CLIENTS = 'ACTIVE_CLIENTS';
    case INACTIVE_CLIENTS = 'INACTIVE_CLIENTS';

    public function getStateTitle($state)
    {
        return match ($this) {
            BoardType::ACTIVE_CLIENTS => ActiveClientState::from($state)->getTitle(),
            BoardType::INACTIVE_CLIENTS => InactiveClientState::from($state)->getTitle(),
        };
    }

    public function getTitle(): string
    {
        return match ($this) {
            BoardType::ACTIVE_CLIENTS => 'Клиенты в активной работе',
            BoardType::INACTIVE_CLIENTS => 'Клиенты без активной работы',
        };
    }

    public function getStates(): array
    {
        return match ($this) {
            BoardType::ACTIVE_CLIENTS => ActiveClientState::cases(),
            BoardType::INACTIVE_CLIENTS => InactiveClientState::cases(),
        };
    }

    /**
     * @param string ...$except
     *
     * @return array
     */
    public function getPlainStates(...$except): array
    {
        $states = match ($this) {
            BoardType::ACTIVE_CLIENTS => ActiveClientState::cases(),
            BoardType::INACTIVE_CLIENTS => InactiveClientState::cases(),
        };

        $result = [];

        /** @var BackedEnum $state */
        foreach ($states as $state) {
            if (in_array($state->value, $except)) {
                continue;
            }

            $result[] = $state->value;
        }

        return $result;
    }
}
