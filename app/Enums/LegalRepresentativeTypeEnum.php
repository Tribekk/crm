<?php

namespace App\Enums;

use App\Enums\Traits\WithTitle;
use Illuminate\Support\Str;
use MyCLabs\Enum\Enum;

/**
 * @method static LegalRepresentativeTypeEnum NONE()
 * @method static LegalRepresentativeTypeEnum FOR_PUB_CITIZEN()
 * @method static LegalRepresentativeTypeEnum RELAT_FOR_PUB_CITIZEN()
 * @method static LegalRepresentativeTypeEnum OFFIC_PUB_INT_ORG()
 * @method static LegalRepresentativeTypeEnum PUB_OFFIC_RUS()
 * @method static LegalRepresentativeTypeEnum DIRECT_BANK_RUS()
 * @method static LegalRepresentativeTypeEnum PUB_OFFIC_RUS_PRESIDENT()
 * @method static LegalRepresentativeTypeEnum PUB_OFFIC_BANK_RUS()
 * @method static LegalRepresentativeTypeEnum GOV_CORP_RUS()
 */
class LegalRepresentativeTypeEnum extends Enum
{
    use WithTitle;
    
    public const NONE = null;
    public const FOR_PUB_CITIZEN = 'FOR_PUB_CITIZEN';
    public const RELAT_FOR_PUB_CITIZEN = 'RELAT_FOR_PUB_CITIZEN';
    public const OFFIC_PUB_INT_ORG = 'OFFIC_PUB_INT_ORG';
    public const PUB_OFFIC_RUS = 'PUB_OFFIC_RUS';
    public const DIRECT_BANK_RUS = 'DIRECT_BANK_RUS';
    public const PUB_OFFIC_RUS_PRESIDENT = 'PUB_OFFIC_RUS_PRESIDENT';
    public const PUB_OFFIC_BANK_RUS = 'PUB_OFFIC_BANK_RUS';
    public const GOV_CORP_RUS = 'GOV_CORP_RUS';
   
    public static array $titles = [
       self::NONE => 'Нет данных', 
       self::FOR_PUB_CITIZEN => 'Иностранное публичное должностное лицо', 
       self::RELAT_FOR_PUB_CITIZEN => 'Супруг или близкий родственник публичного должностного лица', 
       self::OFFIC_PUB_INT_ORG => 'Должностное лицо публичной международной организации', 
       self::PUB_OFFIC_RUS => 'Лицо, замещающее (занимающее) государственную должность Российской Федерации', 
       self::DIRECT_BANK_RUS => 'Лицо, замещающее (занимающее) должность члена Совета директоров Банка России', 
       self::PUB_OFFIC_RUS_PRESIDENT => 'Лицо, замещающее (занимающее) должность федеральной государственной службы, назначение на которую и освобождение от которой осуществляются Президентом Российской Федерации или Правительством Российской Федерации', 
       self::PUB_OFFIC_BANK_RUS => 'Лицо, замещающее (занимающее) должность в Банке России', 
       self::GOV_CORP_RUS => 'Лицо, замещающее (занимающее) должность в государственной корпорации и иной организации, созданной Российской Федерацией на основании федеральных законов', 
    ];

    public function toCamel(): ?string 
    {
        if ($this->getValue() === null) {
            return null;
        } 
        return (string)Str::of($this->getValue())->lower()->camel()->ucfirst();
    }
}
