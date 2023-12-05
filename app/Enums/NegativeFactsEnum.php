<?php

namespace App\Enums;

use Illuminate\Support\Str;
use MyCLabs\Enum\Enum;

/**
 * @method static NegativeFactsEnum NULL()                       Нет данных
 * @method static NegativeFactsEnum NO_FACTS()                   Негативные факторы отсутствуют
 * @method static NegativeFactsEnum NO_MONEY()                   Имеются факты неисполнения своих денежных обязательств по - причине отсутствия денежных средств на банковских счетах
 * @method static NegativeFactsEnum PRODACT_BANKRUP()            Ведется производство о несостоятельности (банкротстве)
 * @method static NegativeFactsEnum RECOG_BANKRUP()              Имеются вступившие в силу решения судебных органов о признании несостоятельным (банкротом)
 * @method static NegativeFactsEnum LIQUIDATION()                Проводится процедура ликвидации
 * @method static NegativeFactsEnum FINES()                      Неисполненная обязанность по уплате налогов, сборов, пеней, штрафов
 */
class NegativeFactsEnum extends Enum
{
    public const NULL = null;
    public const NO_FACTS = 'NO_FACTS';
    public const NO_MONEY = 'NO_MONEY';
    public const PRODACT_BANKRUP = 'PRODACT_BANKRUP';
    public const RECOG_BANKRUP = 'RECOG_BANKRUP';
    public const LIQUIDATION = 'LIQUIDATION';
    public const FINES = 'FINES';

    public function toStudly(): string
    {
        return (string)Str::of($this->getValue())->lower()->studly();
    }
}
