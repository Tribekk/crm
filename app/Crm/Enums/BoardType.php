<?php

namespace App\Crm\Enums;

enum BoardType: string
{
    case LEADS = 'LEADS';
    case ACTIVE_CLIENTS = 'ACTIVE_CLIENTS';

    public function getTitle(): string
    {
        return match ($this) {
            BoardType::LEADS => 'База - Лиды',
            BoardType::ACTIVE_CLIENTS => 'Клиенты в активной работе',
        };
    }

    public function getStates(): array
    {
        return match ($this) {
            BoardType::LEADS => LeadState::cases(),
            BoardType::ACTIVE_CLIENTS => ActiveClientState::cases(),
        };
    }

    public function getPlainStates(...$except): array
    {
        $states = match ($this) {
            BoardType::LEADS => LeadState::cases(),
            BoardType::ACTIVE_CLIENTS => ActiveClientState::cases(),
        };

        $result = [];

        /** @var \BackedEnum $state */
        foreach ($states as $state) {
            if (in_array($state, $except)) {
                continue;
            }

            $result[] = $state->value;
        }

        return $result;
    }
}
