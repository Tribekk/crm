<?php

namespace App\Crm\Enums;

enum LeadState: string implements DealState
{
    case UNSORTED = 'UNSORTED';
    case CALLBACK = 'CALLBACK';
    case INITIAL_DOCUMENTS_REQUEST = 'INITIAL_DOCUMENTS_REQUEST';
    case HIGH_GRADE = 'HIGH_GRADE';
    case LOW_GRADE = 'LOW_GRADE';
    case UPLOADING = 'UPLOADING';


    public function getTitle(): string
    {
        return match ($this) {
            LeadState::UNSORTED => 'Неразобранные клиенты',
            LeadState::CALLBACK => 'Перезвонить',
            LeadState::INITIAL_DOCUMENTS_REQUEST => 'Первичный запрос документов',
            LeadState::HIGH_GRADE => 'Качественный лид',
            LeadState::LOW_GRADE => 'Некачественный лид',
            LeadState::UPLOADING => 'Выгрузка',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            LeadState::UNSORTED => 'blue',
            LeadState::CALLBACK => 'orange',
            LeadState::INITIAL_DOCUMENTS_REQUEST => 'blue',
            LeadState::HIGH_GRADE => 'green',
            LeadState::LOW_GRADE => 'gray',
            LeadState::UPLOADING => 'orange',
        };
    }
}
