<?php

namespace App\Modules\Crm\Enums;

use App\Modules\Crm\Enums\Contracts\HasTitleInterface;
use App\Modules\Crm\Enums\Contracts\PlainValuesInterface;
use App\Modules\Crm\Traits\EnumPlainValues;

enum DealIssuedChannel: string implements HasTitleInterface, PlainValuesInterface
{
    use EnumPlainValues;

    case AGENT = 'AGENT';
    case A_PLAN = 'A_PLAN';
    case AK_BARS = 'AK_BARS';
    case AL_FA_BANK_PRYAMOJ = 'AL_FA_BANK_PRYAMOJ';
    case BANKOR = 'BANKOR';
    case AL_FA_BANK_LIZING = 'AL_FA_BANK_LIZING';
    case AL_FA_BANK_KORP = 'AL_FA_BANK_KORP';
    case EKSPO = 'EKSPO';
    case BANK_KAZANI = 'BANK_KAZANI';
    case BANGARA_TKB_BANK = 'BANGARA_TKB_BANK';
    case BANKON = 'BANKON';
    case VBC = 'VBC';
    case VTB = 'VTB';
    case VELES_TENDER = 'VELES_TENDER';
    case VLADBIZNESBANK = 'VLADBIZNESBANK';
    case VNESHFINBANK = 'VNESHFINBANK';
    case GPB = 'GPB';
    case GOSOBLAKO = 'GOSOBLAKO';
    case GUDFIN = 'GUDFIN';
    case DERZHAVA = 'DERZHAVA';
    case DELO_BANK = 'DELO_BANK';
    case DOM_TZ = 'DOM_TZ';
    case ZETTA_STRAHOVANIE = 'ZETTA_STRAHOVANIE';
    case ZENIT = 'ZENIT';
    case INGOSSTRAH_BANK = 'INGOSSTRAH_BANK';
    case KUBAN_KREDIT = 'KUBAN_KREDIT';
    case LEVOBEREZHNYJ_BANK = 'LEVOBEREZHNYJ_BANK';
    case LOKOBANK = 'LOKOBANK';
    case METALLINVESTBANK = 'METALLINVESTBANK';
    case METKOM = 'METKOM';
    case MULTI_BANK = 'MULTI_BANK';
    case ELFIN = 'ELFIN';
    case MKK_MIKRO_KAPITAL = 'MKK_MIKRO_KAPITAL';
    case MKK_PAPA_FINANS = 'MKK_PAPA_FINANS';
    case MINBANK = 'MINBANK';
    case MODUL_BANK = 'MODUL_BANK';
    case MOSKOMBANK = 'MOSKOMBANK';
    case MOSKOMMERCBANK = 'MOSKOMMERCBANK';
    case MSP = 'MSP';
    case MTS_BANK = 'MTS_BANK';
    case MFK_FORDEVIND_ZAJMY = 'MFK_FORDEVIND_ZAJMY';
    case NS_BANK = 'NS_BANK';
    case POCHTA_BANK = 'POCHTA_BANK';
    case PRIMSOCBANK = 'PRIMSOCBANK';
    case PROMSVYAZ_BANK_TL_FIN = 'PROMSVYAZ_BANK_TL_FIN';
    case PSB_KREDITY = 'PSB_KREDITY';
    case REALIST_BANK = 'REALIST_BANK';
    case ROSBANK_RKO = 'ROSBANK_RKO';
    case RUSSKIJ_STANDART_BANK = 'RUSSKIJ_STANDART_BANK';
    case YOFIN = 'YOFIN';
    case BANK_RUSSKIJ_STANDART = 'BANK_RUSSKIJ_STANDART';
    case ROSSIYA = 'ROSSIYA';
    case RUSNARBANK = 'RUSNARBANK';
    case SBERBANK = 'SBERBANK';
    case SGB = 'SGB';
    case SRAVNI_RU = 'SRAVNI_RU';
    case SOLIDARNOST_ = 'SOLIDARNOST_';
    case STRAHOVOJ_GARANT = 'STRAHOVOJ_GARANT';
    case SIMBA = 'SIMBA';
    case TELEDOK = 'TELEDOK';
    case TENDERTEKH = 'TENDERTEKH';
    case TENDERHAB = 'TENDERHAB';
    case INTERPROM = 'INTERPROM';
    case SBI = 'SBI';
    case TENDERHELP = 'TENDERHELP';
    case TINKOF_BANK = 'TINKOF_BANK';
    case URAL_FD = 'URAL_FD';
    case FENIKS = 'FENIKS';
    case FINTENDER_SOVKOMBANK = 'FINTENDER_SOVKOMBANK';
    case DOCPLAT_PLATFORMA = 'DOCPLAT_PLATFORMA';
    case FINUP = 'FINUP';
    case FINLEO = 'FINLEO';
    case LIKEBG = 'LIKEBG';
    case BBR = 'BBR';
    case AK_BARS_LIZING = 'AK_BARS_LIZING';
    case GOOD_FIN = 'GOOD_FIN';
    case DOC_PLAT = 'DOC_PLAT';
    case JET_LEND = 'JET_LEND';
    case BIZBOOT = 'BIZBOOT';
    case GPB_AVTO_LIZING = 'GPB_AVTO_LIZING';

    public function getTitle(): string
    {
        return match ($this) {
            DealIssuedChannel::AGENT => 'Платеж на агента',
            DealIssuedChannel::A_PLAN => 'А-план',
            DealIssuedChannel::AK_BARS => 'Ак Барс',
            DealIssuedChannel::AL_FA_BANK_PRYAMOJ => 'Альфа-банк (Прямой)',
            DealIssuedChannel::BANKOR => 'БАНКОР',
            DealIssuedChannel::AL_FA_BANK_LIZING => 'Альфа-банк (Лизинг)',
            DealIssuedChannel::AL_FA_BANK_KORP => 'Альфа-банк (Корп)',
            DealIssuedChannel::EKSPO => 'Экспо',
            DealIssuedChannel::BANK_KAZANI => 'Банк Казани',
            DealIssuedChannel::BANGARA_TKB_BANK => 'БАНГАРА (ТКБ банк)',
            DealIssuedChannel::BANKON => 'БАНКОН',
            DealIssuedChannel::GPB_AVTO_LIZING => 'ГПБ АвтоЛизинг',
            DealIssuedChannel::VBC => 'ВБЦ',
            DealIssuedChannel::VTB => 'ВТБ',
            DealIssuedChannel::VELES_TENDER => 'Велес Тендер',
            DealIssuedChannel::VLADBIZNESBANK => 'ВЛАДБИЗНЕСБАНК',
            DealIssuedChannel::VNESHFINBANK => 'ВНЕШФИНБАНК',
            DealIssuedChannel::GPB => 'ГПБ (ТЛ_ФИН)',
            DealIssuedChannel::GOSOBLAKO => 'ГОСОБЛАКО',
            DealIssuedChannel::GUDFIN => 'Гудфин',
            DealIssuedChannel::DERZHAVA => 'ДЕРЖАВА',
            DealIssuedChannel::DELO_BANK => 'ДЕЛО БАНК',
            DealIssuedChannel::DOM_TZ => 'ДОМ ТЗ',
            DealIssuedChannel::ZETTA_STRAHOVANIE => 'ЗЕТТА-СТРАХОВАНИЕ',
            DealIssuedChannel::ZENIT => 'Зенит',
            DealIssuedChannel::INGOSSTRAH_BANK => 'Ингосстрах банк',
            DealIssuedChannel::KUBAN_KREDIT => 'КУБАНЬ КРЕДИТ',
            DealIssuedChannel::LEVOBEREZHNYJ_BANK => 'ЛЕВОБЕРЕЖНЫЙ БАНК',
            DealIssuedChannel::LOKOBANK => 'ЛокоБанк',
            DealIssuedChannel::METALLINVESTBANK => 'Металлинвестбанк',
            DealIssuedChannel::METKOM => 'МЕТКОМ',
            DealIssuedChannel::MULTI_BANK => 'Мульти банк',
            DealIssuedChannel::ELFIN => 'Elfin',
            DealIssuedChannel::MKK_MIKRO_KAPITAL => 'МКК МИКРО КАПИТАЛ',
            DealIssuedChannel::MKK_PAPA_FINANS => 'Папа Финанс',
            DealIssuedChannel::MINBANK => 'МинБАНК',
            DealIssuedChannel::MODUL_BANK => 'МОДУЛЬ БАНК',
            DealIssuedChannel::MOSKOMBANK => 'Москомбанк',
            DealIssuedChannel::MOSKOMMERCBANK => 'Москоммерцбанк',
            DealIssuedChannel::MSP => 'МСП',
            DealIssuedChannel::MTS_BANK => 'МТС банк',
            DealIssuedChannel::MFK_FORDEVIND_ZAJMY => 'МФК "ФОРДЕВИНД" ЗАЙМЫ',
            DealIssuedChannel::NS_BANK => 'НС БАНК',
            DealIssuedChannel::POCHTA_BANK => 'Почта банк',
            DealIssuedChannel::PRIMSOCBANK => 'ПРИМСОЦБАНК',
            DealIssuedChannel::PROMSVYAZ_BANK_TL_FIN => 'Промсвязьбанк (ТЛ_ФИН)',
            DealIssuedChannel::PSB_KREDITY => 'ПСБ КРЕДИТЫ',
            DealIssuedChannel::REALIST_BANK => 'Реалист Банк',
            DealIssuedChannel::ROSBANK_RKO => 'Росбанк (РКО)',
            DealIssuedChannel::RUSSKIJ_STANDART_BANK => 'РУССКИЙ СТАНДАРТ БАНК',
            DealIssuedChannel::YOFIN => 'YoFin',
            DealIssuedChannel::BANK_RUSSKIJ_STANDART => 'Банк Русский стандарт',
            DealIssuedChannel::ROSSIYA => 'Россия',
            DealIssuedChannel::RUSNARBANK => 'Руснарбанк',
            DealIssuedChannel::SBERBANK => 'СБЕРБАНК',
            DealIssuedChannel::SGB => 'СГБ (Прямой)',
            DealIssuedChannel::SRAVNI_RU => 'СРАВНИ РУ',
            DealIssuedChannel::SOLIDARNOST_ => 'СОЛИДАРНОСТЬ',
            DealIssuedChannel::STRAHOVOJ_GARANT => 'Страховой гарант',
            DealIssuedChannel::SIMBA => 'Симба',
            DealIssuedChannel::TELEDOK => 'ТЕЛЕДОК',
            DealIssuedChannel::TENDERTEKH => 'ТЕНДЕРТЕХ',
            DealIssuedChannel::TENDERHAB => 'ТЕНДЕРХАБ',
            DealIssuedChannel::INTERPROM => 'Интерпром',
            DealIssuedChannel::SBI => 'SBI',
            DealIssuedChannel::TENDERHELP => 'Тендерхелп',
            DealIssuedChannel::TINKOF_BANK => 'Тинькоф банк',
            DealIssuedChannel::URAL_FD => 'УРАЛ ФД',
            DealIssuedChannel::FENIKS => 'Феникс',
            DealIssuedChannel::FINTENDER_SOVKOMBANK => 'Финтендер (СОВКОМБАНК)',
            DealIssuedChannel::DOCPLAT_PLATFORMA => 'DocPlat Платформа',
            DealIssuedChannel::FINUP => 'FinUp',
            DealIssuedChannel::FINLEO => 'FinLeo',
            DealIssuedChannel::LIKEBG => 'LikeBG',
            DealIssuedChannel::BBR => 'BBR',
            DealIssuedChannel::AK_BARS_LIZING => 'АкБарс (Лизинг)',
            DealIssuedChannel::GOOD_FIN => 'ГудФин',
            DealIssuedChannel::DOC_PLAT => 'DocPlat',
            DealIssuedChannel::JET_LEND => 'JetLеnd',
            DealIssuedChannel::BIZBOOT => 'Bizboot (ТПП Финанс)',
        };
    }
}
