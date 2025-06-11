<?php

namespace App\Modules\Crm\Enums;

enum ActiveClientState: string implements DealState
{
    case NEW_BID = 'NEW_BID';
    case DOCUMENTS_REQUESTED = 'DOCUMENTS_REQUESTED';
    case DOCUMENTS_RECEIVED = 'DOCUMENTS_RECEIVED';
    case ANALYZING_BID = 'ANALYZING_BID';
    case SENT_TO_BANK = 'SENT_TO_BANK';
    case APPROVED = 'APPROVED';
    case PAID = 'PAID';

    public function getTitle(): string
    {
        return match ($this) {
            ActiveClientState::NEW_BID => 'Новая заявка',
            ActiveClientState::DOCUMENTS_REQUESTED => 'Документы у клиента запросили',
            ActiveClientState::DOCUMENTS_RECEIVED => 'Документы от клиента получили',
            ActiveClientState::ANALYZING_BID => 'Заявка в отделе аналитики',
            ActiveClientState::SENT_TO_BANK => 'Заявка в банк отправлена',
            ActiveClientState::APPROVED => 'Одобрено',
            ActiveClientState::PAID => 'Оплачено',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            ActiveClientState::NEW_BID => 'blue',
            ActiveClientState::DOCUMENTS_REQUESTED => 'yellow-light',
            ActiveClientState::DOCUMENTS_RECEIVED => 'pink',
            ActiveClientState::ANALYZING_BID => 'purple',
            ActiveClientState::SENT_TO_BANK => 'purple-light',
            ActiveClientState::APPROVED => 'orange',
            ActiveClientState::PAID => 'green',
        };
    }

    public function getPriority(): string
    {
        return match ($this) {
            ActiveClientState::NEW_BID => 0,
            ActiveClientState::DOCUMENTS_REQUESTED => 1,
            ActiveClientState::DOCUMENTS_RECEIVED => 2,
            ActiveClientState::ANALYZING_BID => 3,
            ActiveClientState::SENT_TO_BANK => 4,
            ActiveClientState::APPROVED => 5,
            ActiveClientState::PAID => 6,
        };
    }
}
