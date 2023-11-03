<?php

namespace App\Service\Bid\ScoringFree;

use App\Source\FreeData\NalogRu\ServiceNalogSource;
use App\Source\Tagim\TagimSource;
use Carbon\Carbon;

/**
 * Class FreeScoring
 *
 * @author yzen.dev <yzen.dev@gmail.com>
 */
class FreeScoring
{
    private const BAD_REGIONS = ['05', '06', '07', '09', '15', '20', '80', '81', '84', '85', '91', '92'];
    private const REGIONS = [
        '01' => 'Республика Адыгея',
        '02' => 'Республика Башкортостан',
        '03' => 'Республика Бурятия',
        '05' => 'Республика Дагестан',
        '06' => 'Республика Ингушетия',
        '07' => 'Кабардино-Балкарская Республика',
        '08' => 'Республика Калмыкия',
        '09' => 'Карачаево-Черкесская Республика',
        '10' => 'Республика Карелия',
        '11' => 'Республика Коми',
        '12' => 'Республика Марий Эл',
        '13' => 'Республика Мордовия',
        '14' => 'Республика Саха (Якутия)',
        '15' => 'Республика Северная Осетия — Алания',
        '16' => 'Республика Татарстан',
        '17' => 'Республика Тыва',
        '18' => 'Удмуртская Республика',
        '19' => 'Республика Хакасия',
        '20' => 'Чеченская Республика',
        '21' => 'Чувашская Республика',
        '22' => 'Алтайский край',
        '23' => 'Краснодарский край',
        '24' => 'Красноярский край',
        '25' => 'Приморский край',
        '26' => 'Ставропольский край',
        '27' => 'Хабаровский край',
        '28' => 'Амурская область',
        '29' => 'Архангельская область',
        '30' => 'Астраханская область',
        '31' => 'Белгородская область',
        '32' => 'Брянская область',
        '33' => 'Владимирская область',
        '34' => 'Волгоградская область',
        '35' => 'Вологодская область',
        '36' => 'Воронежская область',
        '37' => 'Ивановская область',
        '38' => 'Иркутская область',
        '39' => 'Калининградская область',
        '40' => 'Калужская область',
        '41' => 'Камчатский край',
        '42' => 'Кемеровская область',
        '43' => 'Кировская область',
        '44' => 'Костромская область',
        '45' => 'Курганская область',
        '46' => 'Курская область',
        '47' => 'Ленинградская область',
        '48' => 'Липецкая область',
        '49' => 'Магаданская область',
        '50' => 'Московская область',
        '51' => 'Мурманская область',
        '52' => 'Нижегородская область',
        '53' => 'Новгородская область',
        '54' => 'Новосибирская область',
        '55' => 'Омская область',
        '56' => 'Оренбургская область',
        '57' => 'Орловская область',
        '58' => 'Пензенская область',
        '59' => 'Пермский край',
        '60' => 'Псковская область',
        '61' => 'Ростовская область',
        '62' => 'Рязанская область',
        '63' => 'Самарская область',
        '64' => 'Саратовская область',
        '65' => 'Сахалинская область',
        '66' => 'Свердловская область',
        '67' => 'Смоленская область',
        '68' => 'Тамбовская область',
        '69' => 'Тверская область',
        '70' => 'Томская область',
        '71' => 'Тульская область',
        '72' => 'Тюменская область',
        '73' => 'Ульяновская область',
        '74' => 'Челябинская область',
        '75' => 'Забайкальский край',
        '76' => 'Ярославская область',
        '77' => 'Москва',
        '78' => 'Санкт-Петербург',
        '79' => 'Еврейская автономная область',
        '80' => 'Донецкая народная республика',
        '81' => 'Луганская народная республика',
        '83' => 'Ненецкий автономный округ',
        '84' => 'Херсонская область',
        '85' => 'Запорожская область',
        '86' => 'Ханты-Мансийский автономный округ - Югра',
        '87' => 'Чукотский автономный округ',
        '89' => 'Ямало-Ненецкий автономный округ',
        '91' => 'Республика Крым',
        '92' => 'Севастополь',
    ];

    public function analyze(
        $data,
    )
    {

        $report = [];
        $item = [];
        $item['title'] = 'Принципал действующее юридическое лицо';
        $item['status'] = $data['card']->status === 'ACTUAL' ? 'OK' : 'BAD';
        $item['payload'] = $data['card']->status;
        $report[] = $item;


        $diffInMonths = Carbon::now()->diffInMonths($data['card']->registrationDate);
        $item = [];
        $item['title'] = 'Срок регистрации Принципала';
        $item['status'] = $diffInMonths >= 9 ? 'OK' : 'BAD';
        $item['info'] = $diffInMonths . ' мес.';
        $report[] = $item;

        /**
         * СЮЛСТ
         * Справочник сведений о правоспособности (статусе) юридического лица
         * 101 Находится в стадии ликвидации
         * 107 Регистрирующим органом принято решение о предстоящем исключении юридического лица из ЕГРЮЛ (наличие в ЕГРЮЛ сведений о юридическом лице, в отношении которых внесена запись о недостоверности)
         * 111 Юридическое лицо находится в процессе уменьшения уставного капитала
         * 112 Юридическим лицом принято решение об изменении места нахождения
         * 114 В отношении юридического лица в деле о несостоятельности (банкротстве) введено наблюдение
         * 117 Юридическое лицо признано несостоятельным (банкротом) и в отношении него открыто конкурсное производство
         * 121 Юридическое лицо находится в процессе реорганизации в форме преобразования
         * 124 Юридическое лицо находится в процессе реорганизации в форме присоединения к другому юридическому лицу
         * 132 Юридическое лицо находится в процессе реорганизации в форме присоединения к нему других юридических лиц
         * 801 - Внесение записи о государственной регистрации юридического лица признано ошибочным по решению регистрирующего органа
         * 201 Индивидуальный предприниматель прекратил деятельность в связи с принятием им соответствующего решения
         */

        $item = [];
        $item['title'] = 'Статус организации';
        $item['info'] = $data['card']->egrulStatusName;
        $item['status'] = $data['card']->egrulStatus !== null ? 'WARNING' : 'OK';
        $report[] = $item;

        $item = [];
        $item['title'] = 'Организация в списке о предстоящем исключении недействующих юридических лиц из ЕГРЮЛ';
        $item['status'] = 'OK';
        $item['info'] = $data['card']->egrulStatusName;
        if (in_array($data['card']->egrulStatus, [101, 107, 114, 117, 132, 801])) {
            $item['status'] = 'BAD';
        }
        $report[] = $item;

        $item = [];
        $item['title'] = 'Регион Принципала';
        if ($data['card']->regionCode !== null) {
            $item['status'] = in_array($data['card']->regionCode, self::BAD_REGIONS) ? 'BAD' : 'OK';
            $item['info'] = (self::REGIONS[$data['card']->regionCode] ?? '-') . ' ( ' . $data['card']->regionCode . ' )';
        } else {
            $item['status'] = 'WARNING';
            $item['info'] = 'Недостаточно данных';
        }

        $report[] = $item;


        $item = [];
        $item['title'] = 'Клиент входит в реестр «Микро, малый и средний бизнес»';
        $item['status'] = $data['card']->msp !== null ? 'OK' : 'WARNING';
        $item['info'] = $data['card']->msp !== null ? $data['card']->msp->title : 'Не входит';
        $report[] = $item;

        $item = [];
        $item['title'] = 'Акционер иностранная компания';
        $badFounders = [];
        foreach ($data['card']->founders as $founder) {
            if ($founder->country !== 'РОССИЯ') {
                if ($founder->type === 'ORGANIZATION') {
                    $badFounders[] = [
                        'type' => $founder->type,
                        'fullName' => $founder->fullName,
                        'country' => $founder->country,
                        'sharePercent' => $founder->sharePercent ?? null,
                    ];
                } else {
                    $badFounders[] = [
                        'type' => $founder->type,
                        'fio' => $founder->fio,
                        'country' => $founder->country,
                        'sharePercent' => $founder->sharePercent ?? null,
                    ];
                }

            }
        }

        $item['status'] = empty($badFounders) ? 'OK' : 'BAD';
        $item['info'] = empty($badFounders) ? 'Нет' : 'Обнаружена';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badFounders
        ];
        $report[] = $item;


        $item = [];
        $item['title'] = 'Исполнительный орган был найдена в списке лиц, причастных к экстремистской деятельности или терроризму';

        $badDirectors = [];
        foreach ($data['card']->directors as $director) {
            $isTerrorist = TagimSource::isTerrorist($director->fio);
            if ($isTerrorist) {
                $badDirectors[] = [
                    'type' => $director->type,
                    'fio' => $director->fio,
                    'position' => $director->position
                ];
            }
        }
        $item['status'] = empty($badDirectors) ? 'OK' : 'BAD';
        $item['info'] = empty($badDirectors) ? 'Нет' : 'Обнаружена';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badDirectors
        ];
        $report[] = $item;

        $item = [];
        $item['title'] = 'Исполнительный орган не является резидентом РФ';
        $badDirectors = [];
        $badRequest = false;
        if ($data['card']->okopf !== '1') {
            foreach ($data['card']->directors as $director) {
                if (!isset($director->code)) {
                    $badRequest = true;
                }
                if (!isset($director->code) || $director->code !== '1') {
                    $badDirectors[] = [
                        'type' => $director->type,
                        'fio' => $director->fio,
                        'position' => $director->position,
                        'country' => $director->country ?? null,
                    ];
                }
            }
        };
        $item['status'] = $badRequest === false ? (empty($badDirectors) ? 'OK' : 'BAD') : 'WARNING';
        $item['info'] = $badRequest === false ? (empty($badDirectors) ? 'Нет' : 'Обнаружена') : 'Недостаточно данных';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badDirectors
        ];
        $report[] = $item;



        $item = [];
        $item['title'] = 'Исполнительный орган не является резидентом РФ';
        $badDirectors = [];
        $badRequest = false;
        if ($data['card']->okopf !== '1') {
            foreach ($data['card']->directors as $director) {
                if (!isset($director->code)) {
                    $badRequest = true;
                }
                if (!isset($director->code) || $director->code !== '1') {
                    $badDirectors[] = [
                        'type' => $director->type,
                        'fio' => $director->fio,
                        'position' => $director->position,
                        'country' => $director->country ?? null,
                    ];
                }
            }
        };
        $item['status'] = $badRequest === false ? (empty($badDirectors) ? 'OK' : 'BAD') : 'WARNING';
        $item['info'] = $badRequest === false ? (empty($badDirectors) ? 'Нет' : 'Обнаружена') : 'Недостаточно данных';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badDirectors
        ];
        $report[] = $item;


         $item = [];
         $item['title'] = 'ФИО руководителей были найдены в реестре дисквалифицированных лиц';
         $badDirectors = [];
         $badRequest = false;
         foreach ($data['card']->directors as $director) {
             $nalogService = new ServiceNalogSource();
             $d = $nalogService->check($director->inn);
             if ($d === null) {
                 $badRequest = true;
             }
             if ($d !== null && $d) {
                 $badDirectors[] = [
                     'type' => $director->type,
                     'fio' => $director->fio,
                     'position' => $director->position,
                     'country' => $director->country ?? null,
                     'link' => 'https://service.nalog.ru/disqualified.do#query=' . $director->inn,
                 ];
             }
         }
         $item['status'] = $badRequest === false ? (empty($badDirectors) ? 'OK' : 'BAD') : 'WARNING';
         $item['info'] = $badRequest === false ? (empty($badDirectors) ? 'Нет' : 'Обнаружена') : 'Недостаточно данных';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badDirectors
        ];
         $report[] = $item;


        $item = [];
        $item['title'] = 'Учредитель был найдена в списке лиц, причастных к экстремистской деятельности или терроризму';

        $badFounders = [];
        foreach ($data['card']->founders as $founder) {
            if ($founder->type !== 'ORGANIZATION') {
                $isTerrorist = TagimSource::isTerrorist($director->fio);
                if ($isTerrorist) {
                    $badFounders[] = [
                        'fio' => $director->fio,
                        'position' => $director->position,
                        'type' => $director->type,
                    ];
                }
            }

        }
        $item['status'] = empty($badFounders) ? 'OK' : 'BAD';
        $item['info'] = empty($badFounders) ? 'Нет' : 'Обнаружена';
        $item['payload'] = [
            'type' => 'founderList',
            'list' => $badFounders
        ];
        $report[] = $item;


        $item = [];
        $item['title'] = 'Клиент в Реестре недобросовестных поставщиков в Единой информационной системе в сфере закупок';

        $item['status'] = $data['rnp'] !== null ? 'BAD' : 'OK';
        $item['info'] = $data['rnp'] !== null ? 'Присутствует' : 'Отсутствует';
        $item['payload'] = $data['rnp'] !== null ? [
            'link' => $data['rnp']->link
        ] : null;
        $report[] = $item;

        $item = [];
        $item['title'] = 'Клиент в списке должников в Едином федеральном реестре сведений о банкротстве';


        $item['status'] = $data['bankrot'] !== null ? 'BAD' : 'OK';
        $item['info'] = $data['bankrot'] !== null ? 'Присутствует' : 'Отсутствует';
        $item['payload'] = $data['bankrot'] !== null ? [
            'link' => $data['bankrot']->link
        ] : null;
        $report[] = $item;


        $item = [];
        $item['title'] = 'В ЕГРЮЛ указан признак недостоверности сведений в отношении адреса';
        $item['status'] = $data['card']->invalidAddress !== null ? 'BAD' : 'OK';
        $item['info'] = $data['card']->invalidAddress !== null ? 'Присутствует' : 'Отсутствует';
        $item['payload'] = $data['card']->invalidAddress !== null ? ['text' => $data['card']->invalidAddress->text] : null;
        $report[] = $item;


        $item = [];
        $item['title'] = 'Опыт выполнения гос. контрактов';
        $contract = TagimSource::getContracts($data['card']->inn);

        $item['status'] = $contract->contracts_wo_summ > 0 ? 'OK' : 'WARNING';
        $item['info'] = $contract->contracts_wo_summ > 0 ? 'Присутствует опыт в ' . $contract->contracts_wo_summ . ' контрактах на сумму ' . number_format($contract->contracts_sum, 2, '.', ' ') : 'Отсутствует';
        $item['payload'] = null;
        $report[] = $item;


        $item = [];
        $item['title'] = 'Опыт выполнения гос. контрактов за последние 12 месяцев';
        $contract = TagimSource::getContracts($data['card']->inn, null, Carbon::now()->subMonths(12));

        $item['status'] = $contract->contracts_wo_summ > 0 ? 'OK' : 'WARNING';
        $item['info'] = $contract->contracts_wo_summ > 0 ? 'Присутствует опыт в ' . $contract->contracts_wo_summ . ' контрактах на сумму ' . number_format($contract->contracts_sum, 2, '.', ' ') : 'Отсутствует';
        $item['payload'] = $contract->contracts_wo_summ > 0 ? [
            'sum' => $contract->contracts_wo_summ
        ] : null;
        $report[] = $item;


        if ($data['financial'] !== null) {
            $item = [];
            $item['title'] = 'Чистые активы принципала не должны быть отрицательными';
            $item['status'] = $data['financial']->code_1300 >= 0 ? 'OK' : 'BAD';
            $item['info'] = $data['financial']->code_1300 >= 0 ? 'Входит' : 'Не входит';
            $item['payload'] = $data['financial']->code_1300;
            $report[] = $item;



            $item = [];
            $item['title'] = 'Деятельность принципала не должна быть убыточной';
            $item['status'] = $data['financial']->code_2400 >= 0 ? 'OK' : 'BAD';
            $item['info'] = $data['financial']->code_2400 >= 0 ? 'Входит' : 'Не входит';
            $item['payload'] = $data['financial']->code_2400;
            $report[] = $item;
        }


        return $report;
    }

    /*

    Балансы

    Выручка (код 2110) за последний доступный в открытых источниках год от

    Исполнительные производства более (n)% на последний отчетный год

    Краткосрочные кредиты и займы > 6 среднемесячных выручек

    Наличие просроченной задолженности по налогам и сборам свыше 1 000 руб.



    Арбитражные дела более (n)% на последний отчетный год

    Наличие арбитражных дел в отношении Клиента в качестве Ответчика > 0,5 среднемесячная выручка

    Оставшееся

    Смена единоличного исполнительного органа Клиента 3 (Три) и более раз

    Наличие сообщений третьих лиц о намерении подать на банкротство Клиента (срок действия - 30 календарных дней до даты подачи заявки)

    */
}
