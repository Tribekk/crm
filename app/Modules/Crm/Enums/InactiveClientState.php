<?php

namespace App\Modules\Crm\Enums;

enum InactiveClientState: string implements DealState
{
    case FOR_REMOVAL = 'FOR_REMOVAL';
    case WITHOUT_DOCUMENTS = 'WITHOUT_DOCUMENTS';
    case WITH_DOCUMENTS = 'WITH_DOCUMENTS';
    case ANALYTICS = 'ANALYTICS';
    case WAS_APPROVED = 'WAS_APPROVED';
    case FOR_CALLS = 'FOR_CALLS';

    public function getTitle(): string
    {
        return match ($this) {
            InactiveClientState::FOR_REMOVAL => 'Клиенты на удаление',
            InactiveClientState::WITHOUT_DOCUMENTS => 'Клиент без документов',
            InactiveClientState::WITH_DOCUMENTS => 'Уже есть документы',
            InactiveClientState::ANALYTICS => 'Был в отделе аналитики',
            InactiveClientState::WAS_APPROVED => 'Уже было одобрение',
            InactiveClientState::FOR_CALLS => 'На обзвон',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            InactiveClientState::FOR_REMOVAL => 'yellow',
            InactiveClientState::WITHOUT_DOCUMENTS => 'blue',
            InactiveClientState::WITH_DOCUMENTS => 'yellow-light',
            InactiveClientState::ANALYTICS => 'pink',
            InactiveClientState::WAS_APPROVED => 'purple',
            InactiveClientState::FOR_CALLS => 'purple-light',
        };
    }

    public function getPriority(): int
    {
        return match ($this) {
            InactiveClientState::FOR_REMOVAL => 0,
            InactiveClientState::WITHOUT_DOCUMENTS => 1,
            InactiveClientState::WITH_DOCUMENTS => 2,
            InactiveClientState::ANALYTICS => 3,
            InactiveClientState::WAS_APPROVED => 4,
            InactiveClientState::FOR_CALLS => 5,
        };
    }
}
