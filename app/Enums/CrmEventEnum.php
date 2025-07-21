<?php

declare(strict_types=1);

namespace App\Enums;

use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

/**
 * Class OPFEnum
 *
 * @package App\Enums
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
enum CrmEventEnum: string implements PlainValuesInterface
{
    use EnumPlainValues;

    case DEAL_CREATED = 'deal-created';
    case DEAL_UPDATED = 'deal-updated';
    case DEAL_COMMISSION_UPDATED = 'deal-commission-updated';
    case DEAL_COMMENT = 'deal-comment';
    case COMPANY_CREATED = 'company-created';
    case COMPANY_UPDATED = 'company-updated';
    case COMPANY_COMMENT = 'company-comment';
    case LOG_RECORD = 'log-record';
    case TASK = 'task';
    case TASK_LOG_RECORD = 'task-log-record';
    case TASK_COMMENT = 'task-comment';
    case BID_CREATED = 'bid-created';
    case BID_STATUS_CHANGE = 'bid-status-change';

    public function getTitle(): string
    {
        return match ($this) {
            CrmEventEnum::DEAL_CREATED => 'Сделка создана',
            CrmEventEnum::DEAL_UPDATED => 'Сделка обновлена',
            CrmEventEnum::DEAL_COMMISSION_UPDATED => 'Комиссия обновлена',
            CrmEventEnum::DEAL_COMMENT => 'Комментарий к сделке',
            CrmEventEnum::COMPANY_CREATED => 'Компания создана',
            CrmEventEnum::COMPANY_UPDATED => 'Компания обновлена',
            CrmEventEnum::COMPANY_COMMENT => 'Комментарий к компании',
            CrmEventEnum::LOG_RECORD => 'Событие',
            CrmEventEnum::TASK => 'Задача',
            CrmEventEnum::TASK_LOG_RECORD => 'Событие в задаче',
            CrmEventEnum::TASK_COMMENT => 'Комментарий к задаче',
            CrmEventEnum::BID_CREATED => 'Заявка создана',
            CrmEventEnum::BID_STATUS_CHANGE => 'Изменён статус заявки',
        };
    }
}
