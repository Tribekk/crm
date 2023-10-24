<?php

namespace App\Enums;

/**
 * @method static BankSlugEnum RESO_CREDIT_BANK()
 * @method static BankSlugEnum OTP_BANK_KIK()
 * @method static BankSlugEnum OTP_BANK_BG()
 * @method static BankSlugEnum CREDIT_EUROPE_BANK()
 * @method static BankSlugEnum KUBAN_CREDIT_BANK()
 * @method static BankSlugEnum CAPITAL_KREDIT_BANK()
 * @method static BankSlugEnum REJECTED_BANK()
 * @method static BankSlugEnum FORDEWIND()
 * @method static BankSlugEnum MOSCOMBANK()
 * @method static BankSlugEnum URALSIBBANK()
 * @method static BankSlugEnum ALEFBANK()
 * @method static BankSlugEnum SIMPLEFINANCE()
 * @method static BankSlugEnum ZENIT()
 * @method static BankSlugEnum ABSOLUTBANK()
 * @method static BankSlugEnum PERESVET()
 * @method static BankSlugEnum QIWI_BANK()
 * @method static BankSlugEnum PRIMSOTSBANK()
 * @method static BankSlugEnum AKBARS()
 * @method static BankSlugEnum REALISTBANK()
 * @method static BankSlugEnum REALISTBANK_INTEGRATION()
 * @method static BankSlugEnum URAL_FD_BANK()
 * @method static BankSlugEnum MODULEBANK()
 * @method static BankSlugEnum TINKOFFBANK()
 * @method static BankSlugEnum MKB()
 * @method static BankSlugEnum GAZPROMBANK()
 * @method static BankSlugEnum MULTI_BANK()
 * @method static BankSlugEnum MKB_BANK()
 * @method static BankSlugEnum SOLIDBANK()
 * @method static BankSlugEnum BANKOFKAZAN()
 * @method static BankSlugEnum ATB()
 * @method static BankSlugEnum RUSNARBANK()
 * @method static BankSlugEnum RAIFFEISEN()
 * @method static BankSlugEnum SBERBANK() 
 * @method static BankSlugEnum MSP_BANK()
 * @method static BankSlugEnum SCB_BANK()
 * @method static BankSlugEnum VTB_BANK() 
 * @method static BankSlugEnum ALFA_BANK()
 * @method static BankSlugEnum IPB_BANK() 
 * @method static BankSlugEnum SOYUZ_BANK()
 * @method static BankSlugEnum LEFT_BANK() 
 * @method static BankSlugEnum UBRIR()
 * @method static BankSlugEnum POTOK() 
 */
class BankSlugEnum extends AbstractEnum
{
    public const RESO_CREDIT_BANK = 'resoCreditBank';
    public const OTP_BANK_KIK = 'otpBankKik';
    public const OTP_BANK_BG = 'otpBankBg';
    public const CREDIT_EUROPE_BANK = 'creditEuropeBank';
    public const KUBAN_CREDIT_BANK = 'kubanCreditBank';
    public const CAPITAL_KREDIT_BANK = 'capitalKreditBank';
    public const REJECTED_BANK = 'rejectedBank';
    public const FORDEWIND = 'fordewind';
    public const FAIR_FINANCE = 'fairfinance';
    public const MOSCOMBANK = 'moscombank';
    public const URALSIBBANK = 'uralsibbank';
    public const ALEFBANK = 'alefbank';
    public const SIMPLEFINANCE = 'simplefinance';
    public const ZENIT = 'zenit';
    public const ABSOLUTBANK = 'absolutbank';
    public const PERESVET = 'peresvet';
    public const JETLEND = 'jetlend';
    public const PSBANK = 'psbank';
    public const QIWI_BANK = 'qiwibank';
    public const QIWI_BANK_KIK = 'qiwibankKik';
    public const PRIMSOTSBANK = 'primsotsbank';
    public const AKBARS = 'akbars';
    public const INBANK = 'inbank';
    public const REALISTBANK = 'realistbank';
    public const REALISTBANK_INTEGRATION = 'realistbank_integration';
    public const URAL_FD_BANK = 'uralFd';
    public const MODULEBANK = 'modulebank';
    public const TINKOFFBANK = 'tinkoffbank';
    public const MKB = 'mkb';
    public const GAZPROMBANK = 'gazprombank';
    public const MULTI_BANK = 'multibank';
    public const MKB_BANK = 'mkbBank';
    public const SOLIDBANK = 'solidbank';
    public const BANKOFKAZAN = 'bankofkazan';
    public const ATB = 'atb';
    public const RUSNARBANK = 'rusnarbank';
    public const RAIFFEISEN = 'raiffeisen';
    public const SBERBANK = 'sberbank';
    public const MSP_BANK = 'mspbank';
    public const SCB_BANK = 'scbbank';
    public const VTB_BANK = 'vtbbank';
    public const ALFA_BANK = 'alfabank';
    public const IPB_BANK = 'ipbbank';
    public const SOYUZ_BANK = 'soyuz';
    public const LEFT_BANK = 'leftbank';
    public const UBRIR = 'ubrir';
    public const POTOK = 'potok';

    public static array $titles = [
        self::RESO_CREDIT_BANK => 'РЕСО Кредит',
        self::OTP_BANK_KIK => 'ОТП',
        self::OTP_BANK_BG => 'ОТП',
        self::CREDIT_EUROPE_BANK => 'Кредит Европа Банк',
        self::KUBAN_CREDIT_BANK => 'Кубань Кредит',
        self::CAPITAL_KREDIT_BANK => 'Столичный Кредит',
        self::REJECTED_BANK => 'Индивидуальное рассмотрение',
        self::FORDEWIND => 'Fordewind',
        self::FAIR_FINANCE => 'FairFinance',
        self::MOSCOMBANK => 'Москомбанк',
        self::URALSIBBANK => 'Уралсиб',
        self::ALEFBANK => 'Алеф-Банк',
        self::SIMPLEFINANCE => 'SimpleFinance',
        self::ZENIT => 'Зенит Банк',
        self::ABSOLUTBANK => 'Абсолют Банк',
        self::PERESVET => 'АКБ "Пересвет"',
        self::JETLEND => 'Jetlend',
        self::PSBANK => 'ПСБ',
        self::QIWI_BANK => 'Киви Банк',
        self::PRIMSOTSBANK => 'Примсоцбанк',
        self::AKBARS => 'АкБарс',
        self::INBANK => 'Инбанк',
        self::REALISTBANK => 'Реалист Банк',
        self::REALISTBANK_INTEGRATION => 'Реалист Банк',
        self::URAL_FD_BANK => 'Урал ФД',
        self::MODULEBANK => 'Модуль Банк',
        self::TINKOFFBANK => 'Тинькофф Банк',
        self::MKB => 'Московский Кредитный Банк',
        self::GAZPROMBANK => 'Газпромбанк',
        self::MULTI_BANK => 'Мульти Банк',
        self::MKB_BANK => 'МКБ Банк',
        self::SOLIDBANK => 'СОЛИД',
        self::BANKOFKAZAN => 'Банк Казани',
        self::ATB => 'Азиатско-Тихоокеанский Банк',
        self::RUSNARBANK => 'РУСНАРБАНК',
        self::RAIFFEISEN => 'Райффайзен Банк',
        self::SBERBANK => 'Сбербанк',
        self::MSP_BANK => 'МСП Банк',
        self::SCB_BANK => 'СКБ Банк',
        self::VTB_BANK => 'ВТБ',
        self::ALFA_BANK => 'Альфа Банк',
        self::IPB_BANK => 'Интерпрогрессбанк',
        self::SOYUZ_BANK => 'Банк Союз',
        self::LEFT_BANK => 'Левобережный',
        self::UBRIR => 'УБРиР',
        self::POTOK => 'Поток',
    ];
    
    /**
     * @param mixed $value
     *
     * @return self
     */
    public static function from($value): self
    {
        return parent::from($value);
    }
    
    /**
     * Получить наименование типа продукта
     *
     * @return null|string
     */
    public function getTitle(): ?string
    {
        return self::$titles[$this->getValue()] ?? null;
    }
}
