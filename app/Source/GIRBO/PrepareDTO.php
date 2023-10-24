<?php

namespace App\Source\GIRBO;

use App\Service\FinancialData\DTO\BalanceDTO;

class PrepareDTO
{
    /** @var string Тип формата: Годовая бухгалтерская (финансовая) отчетность */
    private const BUHOTCH = 'BUHOTCH';
    
    /** @var string Тип формата: Упрощенная годовая бухгалтерская (финансовая) отчетность */
    private const BOUPR = 'BOUPR';
    
    /**
     * Сформировать BalanceDTO
     *
     * @param \SimpleXMLElement $xml
     *
     * @return \App\Service\FinancialData\DTO\BalanceDTO
     */
    public static function prepareBalance(\SimpleXMLElement $xml): BalanceDTO
    {
        if (!isset($xml->attributes()->ИдФайл)) {
            return new BalanceDTO();
        }
        if (strrpos($xml->attributes()->ИдФайл, self::BUHOTCH) !== false) {
            return self::prepareBUHOTCHBalance($xml);
        }
        if (strrpos($xml->attributes()->ИдФайл, self::BOUPR) !== false) {
            return self::prepareBOUPRBalance($xml);
        }
        return new BalanceDTO();
    }
    
    /**
     * Годовой бухгалетрский баланс
     *
     * @param \SimpleXMLElement $xml
     *
     * @return \App\Service\FinancialData\DTO\BalanceDTO
     */
    private static function prepareBUHOTCHBalance(\SimpleXMLElement $xml): BalanceDTO
    {
        $dto = new BalanceDTO();
        $dto->loaded_from_api = true;
        if (!isset($xml->Документ)) {
            return $dto;
        }
        // Баланс
        if (isset($xml->Документ->Баланс)) {
            $balance = $xml->Документ->Баланс;
            // Актив
            if (isset($balance->Актив)) {
                $dto->code_1600 = (int)$balance->Актив->attributes()->СумОтч;
                // Внеоборотные активы
                if (isset($balance->Актив->ВнеОбА)) {
                    $dto->code_1100 = (int)$balance->Актив->ВнеОбА->attributes()->СумОтч;
                    // Нематериальные активы
                    if (isset($balance->Актив->ВнеОбА->НематАкт)) {
                        $dto->code_1110 = (int)$balance->Актив->ВнеОбА->НематАкт->attributes()->СумОтч;
                    }
                    // Результаты исследований и разработок
                    if (isset($balance->Актив->ВнеОбА->РезИсслед)) {
                        $dto->code_1120 = (int)$balance->Актив->ВнеОбА->РезИсслед->attributes()->СумОтч;
                    }
                    // Нематериальные поисковые активы
                    if (isset($balance->Актив->ВнеОбА->НеМатПоискАкт)) {
                        $dto->code_1130 = (int)$balance->Актив->ВнеОбА->НеМатПоискАкт->attributes()->СумОтч;
                    }
                    // Материальные поисковые активы
                    if (isset($balance->Актив->ВнеОбА->МатПоискАкт)) {
                        $dto->code_1140 = (int)$balance->Актив->ВнеОбА->МатПоискАкт->attributes()->СумОтч;
                    }
                    // Основные средства
                    if (isset($balance->Актив->ВнеОбА->ОснСр)) {
                        $dto->code_1150 = (int)$balance->Актив->ВнеОбА->ОснСр->attributes()->СумОтч;
                    }
                    // Доходные вложения в материальные ценности
                    if (isset($balance->Актив->ВнеОбА->ВлМатЦен)) {
                        $dto->code_1160 = (int)$balance->Актив->ВнеОбА->ВлМатЦен->attributes()->СумОтч;
                    }
                    // Финансовые вложения
                    if (isset($balance->Актив->ВнеОбА->ФинВлож)) {
                        $dto->code_1170 = (int)$balance->Актив->ВнеОбА->ФинВлож->attributes()->СумОтч;
                    }
                    // Отложенные налоговые активы
                    if (isset($balance->Актив->ВнеОбА->ОтлНалАкт)) {
                        $dto->code_1180 = (int)$balance->Актив->ВнеОбА->ОтлНалАкт->attributes()->СумОтч;
                    }
                    // Прочие внеоборотные активы
                    if (isset($balance->Актив->ВнеОбА->ПрочВнеОбА)) {
                        $dto->code_1190 = (int)$balance->Актив->ВнеОбА->ПрочВнеОбА->attributes()->СумОтч;
                    }
                }
                // Оборотные активы
                if (isset($balance->Актив->ОбА)) {
                    $dto->code_1200 = (int)$balance->Актив->ОбА->attributes()->СумОтч;
                    // Запасы
                    if (isset($balance->Актив->ОбА->Запасы)) {
                        $dto->code_1210 = (int)$balance->Актив->ОбА->Запасы->attributes()->СумОтч;
                    }
                    // Налог на добавленную стоимость по приобретенным ценностям
                    if (isset($balance->Актив->ОбА->НДСПриобрЦен)) {
                        $dto->code_1220 = (int)$balance->Актив->ОбА->НДСПриобрЦен->attributes()->СумОтч;
                    }
                    // Дебиторская задолженность
                    if (isset($balance->Актив->ОбА->ДебЗад)) {
                        $dto->code_1230 = (int)$balance->Актив->ОбА->ДебЗад->attributes()->СумОтч;
                    }
                    // Финансовые вложения (за исключением денежных эквивалентов)
                    if (isset($balance->Актив->ОбА->ФинВлож)) {
                        $dto->code_1240 = (int)$balance->Актив->ОбА->ФинВлож->attributes()->СумОтч;
                    }
                    // Денежные средства и денежные эквиваленты
                    if (isset($balance->Актив->ОбА->ДенежнСр)) {
                        $dto->code_1250 = (int)$balance->Актив->ОбА->ДенежнСр->attributes()->СумОтч;
                    }
                    // Прочие оборотные активы
                    if (isset($balance->Актив->ОбА->ПрочОбА)) {
                        $dto->code_1260 = (int)$balance->Актив->ОбА->ПрочОбА->attributes()->СумОтч;
                    }
                }
            }
            // Пассив
            if (isset($balance->Пассив)) {
                $dto->code_1700 = (int)$balance->Пассив->attributes()->СумОтч;
                // Капитал и резервы
                if (isset($balance->Пассив->КапРез)) {
                    $dto->code_1300 = (int)$balance->Пассив->КапРез->attributes()->СумОтч;
                    // Уставный капитал (складочный капитал, уставной фонд, вклады товарищей)
                    if (isset($balance->Пассив->КапРез->УставКапитал)) {
                        $dto->code_1310 = (int)$balance->Пассив->КапРез->УставКапитал->attributes()->СумОтч;
                    }
                    // Собственные акции, выкупленные у акционеров
                    if (isset($balance->Пассив->КапРез->СобствАкции)) {
                        $dto->code_1320 = (int)$balance->Пассив->КапРез->СобствАкции->attributes()->СумОтч;
                    }
                    // Переоценка внеоборотных активов
                    if (isset($balance->Пассив->КапРез->ПереоцВнеОбА)) {
                        $dto->code_1340 = (int)$balance->Пассив->КапРез->ПереоцВнеОбА->attributes()->СумОтч;
                    }
                    // Добавочный капитал
                    if (isset($balance->Пассив->КапРез->ДобКапитал)) {
                        $dto->code_1350 = (int)$balance->Пассив->КапРез->ДобКапитал->attributes()->СумОтч;
                    }
                    // Резервный капитал
                    if (isset($balance->Пассив->КапРез->РезКапитал)) {
                        $dto->code_1360 = (int)$balance->Пассив->КапРез->РезКапитал->attributes()->СумОтч;
                    }
                    // Нераспределенная прибыль (непокрытый убыток)
                    if (isset($balance->Пассив->КапРез->НераспПриб)) {
                        $dto->code_1370 = (int)$balance->Пассив->КапРез->НераспПриб->attributes()->СумОтч;
                    }
                }
                // Целевое финансирование
                if (isset($balance->Пассив->ЦелевФин)) {
                    $dto->code_1300 = (int)$balance->Пассив->ЦелевФин->attributes()->СумОтч;
                    // Паевой фонд
                    if (isset($balance->Пассив->ЦелевФин->ПайФонд)) {
                        $dto->code_1310 = (int)$balance->Пассив->ЦелевФин->ПайФонд->attributes()->СумОтч;
                    }
                    // Целевой капитал
                    if (isset($balance->Пассив->ЦелевФин->ЦелевКапитал)) {
                        $dto->code_1320 = (int)$balance->Пассив->ЦелевФин->ЦелевКапитал->attributes()->СумОтч;
                    }
                    // Целевые средства
                    if (isset($balance->Пассив->ЦелевФин->ЦелевСредства)) {
                        $dto->code_1350 = (int)$balance->Пассив->ЦелевФин->ЦелевСредства->attributes()->СумОтч;
                    }
                    // Фонд недвижимого и особо ценного движимого имущества
                    if (isset($balance->Пассив->ЦелевФин->ФондИмущ)) {
                        $dto->code_1360 = (int)$balance->Пассив->ЦелевФин->ФондИмущ->attributes()->СумОтч;
                    }
                    // Резервный и иные целевые фонды
                    if (isset($balance->Пассив->ЦелевФин->РезервИнЦФ)) {
                        $dto->code_1370 = (int)$balance->Пассив->ЦелевФин->РезервИнЦФ->attributes()->СумОтч;
                    }
                }
                // Долгосрочные обязательства
                if (isset($balance->Пассив->ДолгосрОбяз)) {
                    $dto->code_1400 = (int)$balance->Пассив->ДолгосрОбяз->attributes()->СумОтч;
                    // Уставный капитал (складочный капитал, уставной фонд, вклады товарищей)
                    if (isset($balance->Пассив->ДолгосрОбяз->ЗаемСредств)) {
                        $dto->code_1410 = (int)$balance->Пассив->ДолгосрОбяз->ЗаемСредств->attributes()->СумОтч;
                    }
                    // Отложенные налоговые обязательства
                    if (isset($balance->Пассив->ДолгосрОбяз->ОтложНалОбяз)) {
                        $dto->code_1420 = (int)$balance->Пассив->ДолгосрОбяз->ОтложНалОбяз->attributes()->СумОтч;
                    }
                    // Оценочные обязательства
                    if (isset($balance->Пассив->ДолгосрОбяз->ОценОбяз)) {
                        $dto->code_1430 = (int)$balance->Пассив->ДолгосрОбяз->ОценОбяз->attributes()->СумОтч;
                    }
                    // Прочие обязательства
                    if (isset($balance->Пассив->ДолгосрОбяз->ПрочОбяз)) {
                        $dto->code_1450 = (int)$balance->Пассив->ДолгосрОбяз->ПрочОбяз->attributes()->СумОтч;
                    }
                }
                // Краткосрочные обязательства
                if (isset($balance->Пассив->КраткосрОбяз)) {
                    $dto->code_1500 = (int)$balance->Пассив->КраткосрОбяз->attributes()->СумОтч;
                    // Заемные средства
                    if (isset($balance->Пассив->КраткосрОбяз->ЗаемСредств)) {
                        $dto->code_1510 = (int)$balance->Пассив->КраткосрОбяз->ЗаемСредств->attributes()->СумОтч;
                    }
                    // Кредиторская задолженность
                    if (isset($balance->Пассив->КраткосрОбяз->КредитЗадолж)) {
                        $dto->code_1520 = (int)$balance->Пассив->КраткосрОбяз->КредитЗадолж->attributes()->СумОтч;
                    }
                    // Доходы будущих периодов
                    if (isset($balance->Пассив->КраткосрОбяз->ДоходБудущ)) {
                        $dto->code_1530 = (int)$balance->Пассив->КраткосрОбяз->ДоходБудущ->attributes()->СумОтч;
                    }
                    // Оценочные обязательства
                    if (isset($balance->Пассив->КраткосрОбяз->ОценОбяз)) {
                        $dto->code_1540 = (int)$balance->Пассив->КраткосрОбяз->ОценОбяз->attributes()->СумОтч;
                    }
                    // Прочие обязательства
                    if (isset($balance->Пассив->КраткосрОбяз->ПрочОбяз)) {
                        $dto->code_1550 = (int)$balance->Пассив->КраткосрОбяз->ПрочОбяз->attributes()->СумОтч;
                    }
                }
            }
        }
        // Финансовые результаты
        if (isset($xml->Документ->ФинРез)) {
            $finance = $xml->Документ->ФинРез;
            // Выручка
            if (isset($finance->Выруч)) {
                $dto->code_2110 = (int)$finance->Выруч->attributes()->СумОтч;
            }
            // Себестоимость продаж
            if (isset($finance->СебестПрод)) {
                $dto->code_2120 = (int)$finance->СебестПрод->attributes()->СумОтч;
                $dto->code_2120 = $dto->code_2120 > 0 ? $dto->code_2120 * -1 : $dto->code_2120;
            }
            // Валовая прибыль (убыток)
            if (isset($finance->ВаловаяПрибыль)) {
                $dto->code_2100 = (int)$finance->ВаловаяПрибыль->attributes()->СумОтч;
            }
            // Коммерческие расходы
            if (isset($finance->КомРасход)) {
                $dto->code_2210 = (int)$finance->КомРасход->attributes()->СумОтч;
                $dto->code_2210 = $dto->code_2210 > 0 ? $dto->code_2210 * -1 : $dto->code_2210;
            }
            // Управленческие расходы
            if (isset($finance->УпрРасход)) {
                $dto->code_2220 = (int)$finance->УпрРасход->attributes()->СумОтч;
                $dto->code_2220 = $dto->code_2220 > 0 ? $dto->code_2220 * -1 : $dto->code_2220;
            }
            // Прибыль (убыток) от продаж
            if (isset($finance->ПрибПрод)) {
                $dto->code_2200 = (int)$finance->ПрибПрод->attributes()->СумОтч;
            }
            // Доходы от участия в других организациях
            if (isset($finance->ДоходОтУчаст)) {
                $dto->code_2310 = (int)$finance->ДоходОтУчаст->attributes()->СумОтч;
            }
            // Проценты к получению
            if (isset($finance->ПроцПолуч)) {
                $dto->code_2320 = (int)$finance->ПроцПолуч->attributes()->СумОтч;
            }
            // Проценты к уплате
            if (isset($finance->ПроцУпл)) {
                $dto->code_2330 = (int)$finance->ПроцУпл->attributes()->СумОтч;
                $dto->code_2330 = $dto->code_2330 > 0 ? $dto->code_2330 * -1 : $dto->code_2330;
            }
            // Прочие доходы
            if (isset($finance->ПрочДоход)) {
                $dto->code_2340 = (int)$finance->ПрочДоход->attributes()->СумОтч;
            }
            // Прочие расходы
            if (isset($finance->ПрочРасход)) {
                $dto->code_2350 = (int)$finance->ПрочРасход->attributes()->СумОтч;
                $dto->code_2350 = $dto->code_2350 > 0 ? $dto->code_2350 * -1 : $dto->code_2350;
            }
            // Прибыль (убыток) до налогообложения
            if (isset($finance->ПрибУбДоНал)) {
                $dto->code_2300 = (int)$finance->ПрибУбДоНал->attributes()->СумОтч;
            }
            // Налог на прибыль
            if (isset($finance->НалПриб)) {
                $dto->code_2410 = (int)$finance->НалПриб->attributes()->СумОтч;
                $dto->code_2410 = $dto->code_2410 > 0 ? $dto->code_2410 * -1 : $dto->code_2410;
            }
            // Текущий налог на прибыль
            if (isset($finance->ТекНалПриб)) {
                $dto->code_2411 = (int)$finance->ТекНалПриб->attributes()->СумОтч;
                $dto->code_2411 = $dto->code_2411 > 0 ? $dto->code_2411 * -1 : $dto->code_2411;
            }
            // Отложенный налог на прибыль
            if (isset($finance->ОтложНалПриб)) {
                $dto->code_2412 = (int)$finance->ОтложНалПриб->attributes()->СумОтч;
                $dto->code_2412 = $dto->code_2412 > 0 ? $dto->code_2412 * -1 : $dto->code_2412;
            }
            // Изменение отложенных налоговых обязательств
            if (isset($finance->ИзмНалОбяз)) {
                $dto->code_2430 = (int)$finance->ИзмНалОбяз->attributes()->СумОтч;
            }
            // Изменение отложенных налоговых активов
            if (isset($finance->ИзмНалАктив)) {
                $dto->code_2450 = (int)$finance->ИзмНалАктив->attributes()->СумОтч;
            }
            // Прочее
            if (isset($finance->Прочее)) {
                $dto->code_2460 = (int)$finance->Прочее->attributes()->СумОтч;
                $dto->code_2460 = $dto->code_2460 > 0 ? $dto->code_2460 * -1 : $dto->code_2460;
            }
            // Чистая прибыль (убыток)
            if (isset($finance->ЧистПрибУб)) {
                $dto->code_2400 = (int)$finance->ЧистПрибУб->attributes()->СумОтч;
            }
        }
        return $dto;
    }
    
    /**
     * Упрощенный годовой бухгалетрский баланс
     *
     * @param \SimpleXMLElement $xml
     *
     * @return \App\Service\FinancialData\DTO\BalanceDTO
     */
    private static function prepareBOUPRBalance(\SimpleXMLElement $xml): BalanceDTO
    {
        $dto = new BalanceDTO();
        $dto->loaded_from_api = true;
        if (!isset($xml->Документ)) {
            return $dto;
        }
        // Баланс
        if (isset($xml->Документ->Баланс)) {
            $balance = $xml->Документ->Баланс;
            // Актив
            if (isset($balance->Актив)) {
                $dto->code_1600 = (int)$balance->Актив->attributes()->СумОтч;
                // Материальные внеоборотные активы
                if (isset($balance->Актив->МатВнеАкт)) {
                    $dto->code_1150 = (int)$balance->Актив->МатВнеАкт->attributes()->СумОтч;
                }
                // Нематериальные, финансовые и другие внеоборотные активы
                if (isset($balance->Актив->НеМатФинАкт)) {
                    $dto->code_1170 = (int)$balance->Актив->НеМатФинАкт->attributes()->СумОтч;
                }
                // Запасы
                if (isset($balance->Актив->Запасы)) {
                    $dto->code_1210 = (int)$balance->Актив->Запасы->attributes()->СумОтч;
                }
                // Финансовые и другие оборотные активы
                if (isset($balance->Актив->ФинВлож)) {
                    $dto->code_1230 = (int)$balance->Актив->ФинВлож->attributes()->СумОтч;
                }
                // Денежные средства и денежные эквиваленты
                if (isset($balance->Актив->ДенежнСр)) {
                    $dto->code_1250 = (int)$balance->Актив->ДенежнСр->attributes()->СумОтч;
                }
            }
            // Пассив
            if (isset($balance->Пассив)) {
                $dto->code_1700 = (int)$balance->Пассив->attributes()->СумОтч;
                // Капитал и резервы
                if (isset($balance->Пассив->КапРез)) {
                    $dto->code_1300 = (int)$balance->Пассив->КапРез->attributes()->СумОтч;
                }
                // Целевые средства
                if (isset($balance->Пассив->ЦелевСредства)) {
                    $dto->code_1300 = (int)$balance->Пассив->ЦелевСредства->attributes()->СумОтч;
                }
                // Фонд недвижимого и особо ценного движимого имущества и иные целевые фонды
                if (isset($balance->Пассив->ФондИмущИнЦФ)) {
                    $dto->code_1300 = (int)$balance->Пассив->ФондИмущИнЦФ->attributes()->СумОтч;
                }
                // Долгосрочные заемные средства
                if (isset($balance->Пассив->ДлгЗаемСредств)) {
                    $dto->code_1410 = (int)$balance->Пассив->ДлгЗаемСредств->attributes()->СумОтч;
                }
                // Другие долгосрочные обязательства
                if (isset($balance->Пассив->ДрДолгосрОбяз)) {
                    $dto->code_1450 = (int)$balance->Пассив->ДрДолгосрОбяз->attributes()->СумОтч;
                }
                // Краткосрочные заемные средства
                if (isset($balance->Пассив->КртЗаемСредств)) {
                    $dto->code_1510 = (int)$balance->Пассив->КртЗаемСредств->attributes()->СумОтч;
                }
                // Кредиторская задолженность
                if (isset($balance->Пассив->КредитЗадолж)) {
                    $dto->code_1520 = (int)$balance->Пассив->КредитЗадолж->attributes()->СумОтч;
                }
                // Другие краткосрочные обязательства
                if (isset($balance->Пассив->ДрКраткосрОбяз)) {
                    $dto->code_1550 = (int)$balance->Пассив->ДрКраткосрОбяз->attributes()->СумОтч;
                }
            }
        }
        // Финансовые результаты
        if (isset($xml->Документ->ФинРез)) {
            $finance = $xml->Документ->ФинРез;
            // Выручка
            if (isset($finance->Выруч)) {
                $dto->code_2110 = (int)$finance->Выруч->attributes()->СумОтч;
            }
            // Себестоимость продаж
            if (isset($finance->РасхОбДеят)) {
                $dto->code_2120 = (int)$finance->РасхОбДеят->attributes()->СумОтч;
                $dto->code_2120 = $dto->code_2120 > 0 ? $dto->code_2120 * -1 : $dto->code_2120;
            }
            // Проценты к уплате
            if (isset($finance->ПроцУпл)) {
                $dto->code_2330 = (int)$finance->ПроцУпл->attributes()->СумОтч;
                $dto->code_2330 = $dto->code_2330 > 0 ? $dto->code_2330 * -1 : $dto->code_2330;
            }
            // Прочие доходы
            if (isset($finance->ПрочДоход)) {
                $dto->code_2340 = (int)$finance->ПрочДоход->attributes()->СумОтч;
            }
            // Прочие расходы
            if (isset($finance->ПрочРасход)) {
                $dto->code_2350 = (int)$finance->ПрочРасход->attributes()->СумОтч;
                $dto->code_2350 = $dto->code_2350 > 0 ? $dto->code_2350 * -1 : $dto->code_2350;
            }
            // Налог на прибыль
            if (isset($finance->НалПрибДох)) {
                $dto->code_2410 = (int)$finance->НалПрибДох->attributes()->СумОтч;
                $dto->code_2410 = $dto->code_2410 > 0 ? $dto->code_2410 * -1 : $dto->code_2410;
            }
            // Чистая прибыль (убыток)
            if (isset($finance->ЧистПрибУб)) {
                $dto->code_2400 = (int)$finance->ЧистПрибУб->attributes()->СумОтч;
            }
        }
        return $dto;
    }
    
}
