<?php

namespace App\Crm\Enums;

use App\Models\User;

class AmoCrmMapper
{
    /**
     * @param BoardType $type
     * @param int       $amoCrmId
     *
     * @return ActiveClientState|InactiveClientState|null
     */
    public static function getStatus(BoardType $type, int $amoCrmId): ActiveClientState|InactiveClientState|null
    {
        return match ($type) {
            BoardType::ACTIVE_CLIENTS => match ($amoCrmId) {
                37812307 => ActiveClientState::NEW_BID,
                37812310 => ActiveClientState::DOCUMENTS_REQUESTED,
                37812316 => ActiveClientState::DOCUMENTS_RECEIVED,
                43802179 => ActiveClientState::ANALYZING_BID,
                37818604 => ActiveClientState::SENT_TO_BANK,
                37818607 => ActiveClientState::APPROVED,
                142 => ActiveClientState::PAID,
                default => null
            },
            BoardType::INACTIVE_CLIENTS => match ($amoCrmId) {
                37818670 => InactiveClientState::FOR_REMOVAL,
                38347099 => InactiveClientState::WITHOUT_DOCUMENTS,
                37818526 => InactiveClientState::WITH_DOCUMENTS,
                39863659 => InactiveClientState::ANALYTICS,
                37818529 => InactiveClientState::WAS_APPROVED,
                37818667 => ActiveClientState::PAID,
                67343618, 142, 143 => InactiveClientState::FOR_CALLS,
                default => null
            },
        };
    }

    /**
     * @param string|null $name
     *
     * @return DealClientType|null
     */
    public static function getClientType(?string $name): DealClientType|null
    {
        return match ($name) {
            'Новый' => DealClientType::NEW_CLIENT,
            'Была оплата' => DealClientType::PAYMENT_PERFORMED,
            'Вернувшийся' => DealClientType::RETURNED_CLIENT,
            default => null
        };
    }

    /**
     * @param string|null $name
     *
     * @return DealProductType|null
     */
    public static function getProductType(?string $name): DealProductType|null
    {
        return match ($name) {
            '44 ФЗ /615 ФЗ' => DealProductType::FZ_44,
            '223 ФЗ' => DealProductType::FZ_223,
            'КБГ' => DealProductType::KBG,
            'Кредит' => DealProductType::CREDIT,
            'ТС' => DealProductType::TZ,
            default => null
        };
    }

    /**
     * @param string|null $name
     *
     * @return DealSourceType|null
     */
    public static function getSourceType(?string $name): DealSourceType|null
    {
        return match ($name) {
            'Агенты' => DealSourceType::AGENTS,
            'Прямой' => DealSourceType::DIRECT,
            'Вход' => DealSourceType::ENTRY,
            'Холодный обзвон' => DealSourceType::COLD_DIAL,
            'Рекомендация' => DealSourceType::RECOMMENDATIONS,
            'ТС' => DealSourceType::TS,
            default => null
        };
    }

    public static function getUser(?string $fio): User|null
    {
        $email = match ($fio) {
            'Миша Немченко' => 'mike.nemchenko@mail.ru',
            'Миша Тришин' => 'trishin2702@gmail.com',
            'Морозова Даша' => 'Morozkodawa@yandex.ru',
            'Мотитвина Анна' => 'molitvina.anna@yandex.ru',
            'Никита Иванков' => 'nivankov285@gmail.com',
            'Тиымкив Эльдар' => 't.eldarrr@gmail.com',
            'Саша Жук' => 'fkc.aleksander@mail.ru',
            'Дурядко Валерия' => 'Valeriya.d88@mail.ru',
            'Губин михаил' => 'zorecocenter74@mail.ru',
            default => null
        };
        return $email ? User::where('email', $email)->first() : null;
    }
}
