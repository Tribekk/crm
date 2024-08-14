<?php

namespace App\Crm\Enums;

enum ActiveClientState: string implements DealState
{
    case NOT_IN_USE = 'NOT_IN_USE';
    case NEW_BID = 'NEW_BID';
    case DOCUMENTS_REQUESTED = 'DOCUMENTS_REQUESTED';
    case DOCUMENTS_RECEIVED = 'DOCUMENTS_RECEIVED';
    case ANALYZING_BID = 'ANALYZING_BID';
    case SENT_TO_BANK = 'SENT_TO_BANK';
    case APPROVED = 'APPROVED';

    public function getTitle(): string
    {
        return match ($this) {
            ActiveClientState::NOT_IN_USE => 'Не пользуемся',
            ActiveClientState::NEW_BID => 'Новая заявка',
            ActiveClientState::DOCUMENTS_REQUESTED => 'Документы у клиента запросили',
            ActiveClientState::DOCUMENTS_RECEIVED => 'Документы от клиента получили',
            ActiveClientState::ANALYZING_BID => 'Заявка в отделе аналитики',
            ActiveClientState::SENT_TO_BANK => 'Заявка в банк отправлена',
            ActiveClientState::APPROVED => 'Одобрено',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            ActiveClientState::NOT_IN_USE => 'yellow',
            ActiveClientState::NEW_BID => 'blue',
            ActiveClientState::DOCUMENTS_REQUESTED => 'yellow-light',
            ActiveClientState::DOCUMENTS_RECEIVED => 'pink',
            ActiveClientState::ANALYZING_BID => 'purple',
            ActiveClientState::SENT_TO_BANK => 'purple-light',
            ActiveClientState::APPROVED => 'orange',
        };
    }
}
