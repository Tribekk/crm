<?php

declare(strict_types=1);

namespace App\Service\FinancialData\DTO;

class BalanceDTO
{
    /** @var int Внеоборотные активы: Нематериальные активы (НематАкт) */
    public int $code_1110 = 0;
    
    /** @var int Внеоборотные активы: Результаты исследований и разработок (РезИсслед) */
    public int $code_1120 = 0;
    
    /** @var int Внеоборотные активы: Нематериальные поисковые активы (НеМатПоискАкт) */
    public int $code_1130 = 0;
    
    /** @var int Внеоборотные активы: Материальные поисковые активы (МатПоискАкт) */
    public int $code_1140 = 0;
    
    /** @var int
     * Внеоборотные активы: Основные средства (ОснСр)
     * Материальные внеоборотные активы (МатВнеАкт) [УПР]
     */
    public int $code_1150 = 0;
    
    /** @var int Внеоборотные активы: Доходные вложения в материальные ценности (ВлМатЦен) */
    public int $code_1160 = 0;
    
    /** @var int
     * Внеоборотные активы: Финансовые вложения (ФинВлож)
     * Нематериальные, финансовые и другие внеоборотные активы (НеМатФинАкт) [УПР]
     */
    public int $code_1170 = 0;
    
    /** @var int Внеоборотные активы: Отложенные налоговые активы (ОтлНалАкт) */
    public int $code_1180 = 0;
    
    /** @var int Внеоборотные активы: Прочие внеоборотные активы (ПрочВнеОбА) */
    public int $code_1190 = 0;
    
    /** @var int Внеоборотные активы (ВнеОбА) */
    public int $code_1100 = 0;
    
    /** @var int
     * Оборотные активы: Запасы (Запасы)
     * Запасы (Запасы) [УПР]
     */
    public int $code_1210 = 0;
    
    /** @var int Оборотные активы: Налог на добавленную стоимость по приобретенным ценностям (НДСПриобрЦен) */
    public int $code_1220 = 0;
    
    /** @var int
     * Оборотные активы: Дебиторская задолженность (ДебЗад)
     * Финансовые и другие оборотные активы (ФинВлож)
     */
    public int $code_1230 = 0;
    
    /** @var int Оборотные активы: Финансовые вложения (за исключением денежных эквивалентов) (ФинВлож) */
    public int $code_1240 = 0;
    
    /** @var int
     * Оборотные активы: Денежные средства и денежные эквиваленты (ДенежнСр)
     * Денежные средства и денежные эквиваленты (ДенежнСр) [УПР]
     */
    public int $code_1250 = 0;
    
    /** @var int Оборотные активы: Прочие оборотные активы (ПрочОбА) */
    public int $code_1260 = 0;
    
    /** @var int Оборотные активы (ОбА) */
    public int $code_1200 = 0;
    
    /** @var int Актив (Актив) */
    public int $code_1600 = 0;
    
    /** @var int
     * Капитал и резервы: Уставный капитал (складочный капитал, уставной фонд, вклады товарищей) (УставКапитал)
     * Целевое финансирование: Паевой фонд (ПайФонд)
     */
    public int $code_1310 = 0;
    
    /** @var int
     * Капитал и резервы: Собственные акции, выкупленные у акционеров (СобствАкции)
     * Целевое финансирование: Целевой капитал (ЦелевКапитал)
     */
    public int $code_1320 = 0;
    
    /** @var int Капитал и резервы: Переоценка внеоборотных активов (ПереоцВнеОбА) */
    public int $code_1340 = 0;
    
    /** @var int
     * Капитал и резервы: Добавочный капитал (без переоценки) (ДобКапитал)
     * Целевое финансирование: Целевые средства (ЦелевСредства)
     */
    public int $code_1350 = 0;
    
    /** @var int
     * Капитал и резервы: Резервный капитал (РезКапитал)
     * Целевое финансирование: Фонд недвижимого и особо ценного движимого имущества (ФондИмущ)
     */
    public int $code_1360 = 0;
    
    /** @var int
     * Капитал и резервы: Нераспределенная прибыль (непокрытый убыток) (НераспПриб)
     * Целевое финансирование: Резервный и иные целевые фонды (РезервИнЦФ)
     */
    public int $code_1370 = 0;
    
    /** @var int
     * Капитал и резервы (КапРез)
     * Целевое финансирование (ЦелевФин)
     * Капитал и резервы (КапРез) [УПР]
     * Целевые средства (ЦелевСредства) [УПР]
     * Фонд недвижимого и особо ценного движимого имущества и иные целевые фонды (ФондИмущИнЦФ) [УПР]
     */
    public int $code_1300 = 0;
    
    /** @var int
     * Долгосрочные обязательства: Заемные средства (ЗаемСредств)
     * Долгосрочные заемные средства (ДлгЗаемСредств) [УПР]
     */
    public int $code_1410 = 0;
    
    /** @var int Долгосрочные обязательства: Отложенные налоговые обязательства (ОтложНалОбяз) */
    public int $code_1420 = 0;
    
    /** @var int Долгосрочные обязательства: Оценочные обязательства (ОценОбяз) */
    public int $code_1430 = 0;
    
    /** @var int
     * Долгосрочные обязательства: Прочие обязательства (ПрочОбяз)
     * Другие долгосрочные обязательства (ДрДолгосрОбяз) [УПР]
     */
    public int $code_1450 = 0;
    
    /** @var int Долгосрочные обязательства (ДолгосрОбяз) */
    public int $code_1400 = 0;
    
    /** @var int
     * Краткосрочные обязательства: Заемные средства (ЗаемСредств)
     * Краткосрочные заемные средства (КртЗаемСредств) [УПР]
     */
    public int $code_1510 = 0;
    
    /** @var int
     * Краткосрочные обязательства: Кредиторская задолженность (КредитЗадолж)
     * Кредиторская задолженность (КредитЗадолж) [УПР]
     */
    public int $code_1520 = 0;
    
    /** @var int Краткосрочные обязательства: Доходы будущих периодов (ДоходБудущ) */
    public int $code_1530 = 0;
    
    /** @var int Краткосрочные обязательства: Оценочные обязательства (ОценОбяз) */
    public int $code_1540 = 0;
    
    /** @var int
     * Краткосрочные обязательства: Прочие обязательства (ПрочОбяз)
     * Другие краткосрочные обязательства (ДрКраткосрОбяз) [УПР]
     */
    public int $code_1550 = 0;
    
    /** @var int Краткосрочные обязательства (КраткосрОбяз) */
    public int $code_1500 = 0;
    
    /** @var int Пассив (Пассив) */
    public int $code_1700 = 0;
    
    /** @var int Отчет о финансовых результатах: Выручка (Выруч) */
    public int $code_2110 = 0;
    
    /** @var int
     * Отчет о финансовых результатах: Себестоимость продаж (СебестПрод)
     * Расходы по обычной деятельности (РасхОбДеят) [УПР]
     */
    public int $code_2120 = 0;
    
    /** @var int Отчет о финансовых результатах: Валовая прибыль (убыток) (ВаловаяПрибыль) */
    public int $code_2100 = 0;
    
    /** @var int Отчет о финансовых результатах: Коммерческие расходы (КомРасход) */
    public int $code_2210 = 0;
    
    /** @var int Отчет о финансовых результатах: Управленческие расходы (УпрРасход) */
    public int $code_2220 = 0;
    
    /** @var int Отчет о финансовых результатах: Прибыль (убыток) от продаж (ПрибПрод) */
    public int $code_2200 = 0;
    
    /** @var int Отчет о финансовых результатах: Доходы от участия в других организациях (ДоходОтУчаст) */
    public int $code_2310 = 0;
    
    /** @var int Отчет о финансовых результатах: Проценты к получению (ПроцПолуч) */
    public int $code_2320 = 0;
    
    /** @var int Отчет о финансовых результатах: Проценты к уплате (ПроцУпл) */
    public int $code_2330 = 0;
    
    /** @var int Отчет о финансовых результатах: Прочие доходы (ПрочДоход) */
    public int $code_2340 = 0;
    
    /** @var int Отчет о финансовых результатах: Прочие расходы (ПрочРасход) */
    public int $code_2350 = 0;
    
    /** @var int Отчет о финансовых результатах: Прибыль (убыток) до налогообложения (ПрибУбДоНал) */
    public int $code_2300 = 0;
    
    /** @var int
     * Отчет о финансовых результатах: Налог на прибыль (НалПриб)
     * Налоги на прибыль (доходы) (НалПрибДох) [Упр]
     */
    public int $code_2410 = 0;
    
    /** @var int
     * Отчет о финансовых результатах: Текущий налог на прибыль (ТекНалПриб)
     */
    public int $code_2411 = 0;
    
    /** @var int
     * Отчет о финансовых результатах: Отложенный налог на прибыль (ОтложНалПриб)
     */
    public int $code_2412 = 0;
    
    /** @var int Отчет о финансовых результатах: Изменение отложенных налоговых обязательств (ИзмНалОбяз) */
    public int $code_2430 = 0;
    
    /** @var int Отчет о финансовых результатах: Изменение отложенных налоговых активов (ИзмНалАктив) */
    public int $code_2450 = 0;
    
    /** @var int Отчет о финансовых результатах: Прочее (Прочее) */
    public int $code_2460 = 0;
    
    /** @var int Отчет о финансовых результатах: Чистая прибыль (убыток) (ЧистПрибУб) */
    public int $code_2400 = 0;
    
    /** @var bool Загрузка данных из открытых источников */
    public bool $loaded_from_api = false;
    
    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
    

    /**
     * @param $args
     *
     * @return \App\Service\FinancialData\DTO\BalanceDTO
     */
    public function transform($args)
    {
        $balanceDTO = new self();
        $balanceDTO->code_1110 = $args['code_1110'] ?? 0;
        $balanceDTO->code_1120 = $args['code_1120'] ?? 0;
        $balanceDTO->code_1130 = $args['code_1130'] ?? 0;
        $balanceDTO->code_1140 = $args['code_1140'] ?? 0;
        $balanceDTO->code_1150 = $args['code_1150'] ?? 0;
        $balanceDTO->code_1160 = $args['code_1160'] ?? 0;
        $balanceDTO->code_1170 = $args['code_1170'] ?? 0;
        $balanceDTO->code_1180 = $args['code_1180'] ?? 0;
        $balanceDTO->code_1190 = $args['code_1190'] ?? 0;
        $balanceDTO->code_1100 = $args['code_1100'] ?? 0;
        $balanceDTO->code_1210 = $args['code_1210'] ?? 0;
        $balanceDTO->code_1220 = $args['code_1220'] ?? 0;
        $balanceDTO->code_1230 = $args['code_1230'] ?? 0;
        $balanceDTO->code_1240 = $args['code_1240'] ?? 0;
        $balanceDTO->code_1250 = $args['code_1250'] ?? 0;
        $balanceDTO->code_1260 = $args['code_1260'] ?? 0;
        $balanceDTO->code_1200 = $args['code_1200'] ?? 0;
        $balanceDTO->code_1600 = $args['code_1600'] ?? 0;
        $balanceDTO->code_1310 = $args['code_1310'] ?? 0;
        $balanceDTO->code_1320 = $args['code_1320'] ?? 0;
        $balanceDTO->code_1340 = $args['code_1340'] ?? 0;
        $balanceDTO->code_1350 = $args['code_1350'] ?? 0;
        $balanceDTO->code_1360 = $args['code_1360'] ?? 0;
        $balanceDTO->code_1370 = $args['code_1370'] ?? 0;
        $balanceDTO->code_1300 = $args['code_1300'] ?? 0;
        $balanceDTO->code_1410 = $args['code_1410'] ?? 0;
        $balanceDTO->code_1420 = $args['code_1420'] ?? 0;
        $balanceDTO->code_1430 = $args['code_1430'] ?? 0;
        $balanceDTO->code_1450 = $args['code_1450'] ?? 0;
        $balanceDTO->code_1400 = $args['code_1400'] ?? 0;
        $balanceDTO->code_1510 = $args['code_1510'] ?? 0;
        $balanceDTO->code_1520 = $args['code_1520'] ?? 0;
        $balanceDTO->code_1530 = $args['code_1530'] ?? 0;
        $balanceDTO->code_1540 = $args['code_1540'] ?? 0;
        $balanceDTO->code_1550 = $args['code_1550'] ?? 0;
        $balanceDTO->code_1500 = $args['code_1500'] ?? 0;
        $balanceDTO->code_1700 = $args['code_1700'] ?? 0;
        $balanceDTO->code_2110 = $args['code_2110'] ?? 0;
        $balanceDTO->code_2120 = $args['code_2120'] ?? 0;
        $balanceDTO->code_2100 = $args['code_2100'] ?? 0;
        $balanceDTO->code_2210 = $args['code_2210'] ?? 0;
        $balanceDTO->code_2220 = $args['code_2220'] ?? 0;
        $balanceDTO->code_2200 = $args['code_2200'] ?? 0;
        $balanceDTO->code_2310 = $args['code_2310'] ?? 0;
        $balanceDTO->code_2320 = $args['code_2320'] ?? 0;
        $balanceDTO->code_2330 = $args['code_2330'] ?? 0;
        $balanceDTO->code_2340 = $args['code_2340'] ?? 0;
        $balanceDTO->code_2350 = $args['code_2350'] ?? 0;
        $balanceDTO->code_2300 = $args['code_2300'] ?? 0;
        $balanceDTO->code_2410 = $args['code_2410'] ?? 0;
        $balanceDTO->code_2430 = $args['code_2430'] ?? 0;
        $balanceDTO->code_2450 = $args['code_2450'] ?? 0;
        $balanceDTO->code_2460 = $args['code_2460'] ?? 0;
        $balanceDTO->code_2400 = $args['code_2400'] ?? 0;
        return $balanceDTO;
    }
    
    /**
     * Пустая финансовая отчетность
     *
     * @return bool
     */
    public function isEmpty(): bool
    {
        $values = $this->toArray();
        foreach ($values as $key => $value) {
            if (strpos($key, 'code_') === false) {
                continue;
            }
            if (!empty($value)) {
                return false;
            }
        }
        return true;
    }
    
    public function afterTransform(){
        $this->checkEqualCode1600Code1700();
    }

    /**
     * Проверить равны ли коды 1600 и 1700
     *
     */
    public function checkEqualCode1600Code1700()
    {
        if ($this->code_1700 === $this->code_1600) {
            return;
        }
        if ($this->code_1700 === 0) {
            $this->code_1700 = $this->code_1600;
        } elseif ($this->code_1600 === 0) {
            $this->code_1600 = $this->code_1700;
        }
    }

    /**
     * Пересчитать финансовые показатели
     */
    public function recalculate()
    {
        $this->code_1100 = $this->code_1110
            + $this->code_1120
            + $this->code_1130
            + $this->code_1140
            + $this->code_1150
            + $this->code_1160
            + $this->code_1170
            + $this->code_1180
            + $this->code_1190;
        $this->code_1200 = $this->code_1210
            + $this->code_1220
            + $this->code_1230
            + $this->code_1240
            + $this->code_1250
            + $this->code_1260;
        $this->code_1600 = $this->code_1100
            + $this->code_1200;
        $this->code_1300 = $this->code_1310
            + $this->code_1320
            + $this->code_1340
            + $this->code_1350
            + $this->code_1360
            + $this->code_1370;
        $this->code_1400 = $this->code_1410
            + $this->code_1420
            + $this->code_1430
            + $this->code_1450;
        $this->code_1500 = $this->code_1510
            + $this->code_1520
            + $this->code_1530
            + $this->code_1540
            + $this->code_1550;
        $this->code_1700 = $this->code_1300
            + $this->code_1400
            + $this->code_1500;
        $this->code_2100 = $this->code_2110
            + $this->code_2120;
        $this->code_2200 = $this->code_2100
            + $this->code_2210
            + $this->code_2220;
        $this->code_2300 = $this->code_2200
            + $this->code_2310
            + $this->code_2320
            + $this->code_2330
            + $this->code_2340
            + $this->code_2350;
        $this->code_2400 = $this->code_2300
            + $this->code_2410
            + $this->code_2430
            + $this->code_2450
            + $this->code_2460;
    }
}
