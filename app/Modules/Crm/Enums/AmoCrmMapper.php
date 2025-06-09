<?php

namespace App\Modules\Crm\Enums;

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
            'Вход', 'Вход 2' => DealSourceType::ENTRY,
            'Холодный обзвон' => DealSourceType::COLD_DIAL,
            'Рекомендация' => DealSourceType::RECOMMENDATIONS,
            'ТС' => DealSourceType::AGENTS,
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
            'мещанинова дарья', 'мещанинова Дарья' => 'dariameshchaninova@gmail.com',
            'Джаадов Рустам', 'Рустам Джавадов' => 'rustamda@mail.ru',
            'Крутьева Лера' => 'manager-22@temp.ru',
            'Гладких Светланы' => 'gladkikhsvetlana15@gmail.com',
            'Кузнецов алексей', 'Кузнецов', 'Алексей Кузнецов' => 'theflatmaker@gmail.com',
            'Тришин Миша', 'Тришин' => 'trishin2702@gmail.com',
            'Дарья Морозова', 'Дарья Александровна Морозова',
            'дарья морозова', 'морозова дарья', 'Даша Морозова',
            'морозова дарьч' => 'Morozkodawa@yandex.ru',
            'Иванков Нкита' => 'nivankov285@gmail.com',
            'Александр Шостко', 'ШОСТКО АЛЕКСАНДР', 'шостко александр', 'Александр шостко' => 'shostko1989@mail.ru',
            'Вебер Наатлья' => 'weber777spb@gmail.com',
            'Молитвин АЛексей' => 'alekseimolitvin@yandex.ru',
            'Молитвина' => 'molitvina.anna@yandex.ru',
            'смирнов Михаил', 'Смирнов Миша' => 'Smirnov94_94@mail.ru',
            'Балашов ГРигорий' => 'grisha.olimp@mail.ru',
            'евдокимов павел' => 'manager-019512a7-ed81-703c-9b9d-bdd44a0c61ca@temp.ru',
            'губин Михаил', 'губин михаил' => 'zorecocenter74@mail.ru',
            'онуфриенко юлия' => 'financu81@mail.ru',
            'Ральникова Дарья+' => 'dralnikova@internet.ru',
            'Кропачева Елена' => 'kropacheva2025@inbox.ru',
            'Ажиркова' => 'azhirkova.t@gmail.com',
            'Ходерева Елисавета' => 'Ekh-fkc@mail.ru',
            'трунов Александр' => 'Ckkomarov@yandex.ru',
            'Двурядко валерия' => 'Valeriya.d88@mail.ru',
            'Лосевой Юлии' => 'yulkaloseva@yandex.ru',
            'Репин Дмитрйи' => 'MillionRoseVegas@gmail.com',
            'Мещанинва Дарья' => 'dariameshchaninova@gmail.com',
            'Евсеенко' => 'K12200@mail.ru',
            default => null
        };
        return $email ? User::where('email', $email)->first() : null;
    }

    /**
     * @param int|null $typeId
     *
     * @return DealSourceType|null
     */
    public static function getTaskTypeTitle(?int $typeId): string|null
    {
        return match ($typeId) {
            1, 3677618 => 'Связаться',
            // 2 => 'Встреча',
            // 2208160 => 'Контроль',
            // 2230888 => 'Удаление',
            // 2480134 => 'Срочно',
            2596966 => 'БО/НД',
            2596972, 3076246, 3076250, 3076254, 3076258, 3076262, 3076266, 3076270, 3076274, 3076278, 3180018, 3076282, 3076286, 3076290, 3180022, 3076294 => 'Отработка запрос',
            2596975 => 'Возврат',
            // 2709634 => 'Исправление',
            // 2816562 => 'Возврат клиента',
            default => null
        };
    }

    /**
     * @param int|null $typeId
     *
     * @return int|null
     */
    public static function getTaskEstimateInMinutes(?int $typeId): int|null
    {
        $hours = match ($typeId) {
            3076246 => 0.25,
            3076250 => 0.5,
            3076254 => 1,
            3076258 => 1.5,
            3076262 => 2,
            3076266 => 3,
            3076270 => 4,
            3076274 => 5,
            3076278 => 6,
            3076282 => 7,
            3076286 => 8,
            3076290 => 9,
            3180018 => 12,
            3180022 => 15,
            3076294 => 18,
            default => null
        };
        return $hours * 60;
    }
}
