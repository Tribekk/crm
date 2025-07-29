<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string  $id                      ИД
 * @property ?string $str                     Строка адреса
 * @property ?string $postal_code             Индекс
 * @property ?string $country                 Страна
 * @property ?string $country_iso_code        ISO-код страны
 * @property ?string $federal_district        Федеральный округ
 * @property ?string $region                  Регион
 * @property ?string $region_type             Тип региона (сокращенный)
 * @property ?string $region_type_full        Тип региона
 * @property ?string $region_with_type        Регион с типом
 * @property ?string $area                    Район в регионе
 * @property ?string $area_type               Тип района в регионе (сокращенный)
 * @property ?string $area_type_full          Тип района в регионе
 * @property ?string $area_with_type          Район с типом
 * @property ?string $city                    Город
 * @property ?string $city_type               Тип города (сокращенный)
 * @property ?string $city_type_full          Тип города
 * @property ?string $city_with_type          Город с типом
 * @property ?string $city_area               Административный округ (только для Москвы)
 * @property ?string $city_district           Район города
 * @property ?string $city_district_type      Тип района города (сокращенный)
 * @property ?string $city_district_type_full Тип района города
 * @property ?string $city_district_with_type Район города с типом
 * @property ?string $settlement              Населенный пункт
 * @property ?string $settlement_type         Тип населенного пункта (сокращенный)
 * @property ?string $settlement_type_full    Тип населенного пункта
 * @property ?string $settlement_with_type    Населенный пункт с типом
 * @property ?string $street                  Улица
 * @property ?string $street_type             Тип улицы (сокращенный)
 * @property ?string $street_type_full        Тип улицы
 * @property ?string $street_with_type        Улица с типом
 * @property ?string $stead                   Номер земельного участка
 * @property ?string $stead_type              Тип земельного участка (сокращенный)
 * @property ?string $stead_type_full         Тип земельного участка
 * @property ?string $house                   Дом
 * @property ?string $house_type              Тип дома (сокращенный)
 * @property ?string $house_type_full         Тип дома
 * @property ?string $block                   Корпус/строение
 * @property ?string $block_type              Тип корпуса/строения (сокращенный)
 * @property ?string $block_type_full         Тип корпуса/строения
 * @property ?string $entrance                Подъезд
 * @property ?string $floor                   Этаж
 * @property ?string $flat                    Квартира
 * @property ?string $flat_type               Тип квартиры (сокращенный)
 * @property ?string $flat_type_full          Тип квартиры
 * @property ?string $room                    Комната
 * @property ?string $room_type               Тип комнаты (сокращенный)
 * @property ?string $room_type_full          Тип комнаты
 * @property ?string $fias_id                 ФИАС-код адреса
 * @property ?string $kladr_id                КЛАДР-код адреса
 * @property ?string $okato                   Код ОКАТО
 * @property ?string $oktmo                   Код ОКТМО
 * @property ?string $unparsed_parts          Нераспознанная часть адреса
 */
class Address extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'str',
        'postal_code',
        'country',
        'country_iso_code',
        'federal_district',
        'region',
        'region_type',
        'region_type_full',
        'area',
        'area_type',
        'area_type_full',
        'city',
        'city_type',
        'city_type_full',
        'city_area',
        'city_district',
        'city_district_type',
        'city_district_type_full',
        'settlement',
        'settlement_type',
        'settlement_type_full',
        'street',
        'street_type',
        'street_type_full',
        'stead',
        'stead_type',
        'stead_type_full',
        'house',
        'house_type',
        'house_type_full',
        'block',
        'block_type',
        'block_type_full',
        'entrance',
        'floor',
        'flat',
        'flat_type',
        'flat_type_full',
        'room',
        'room_type',
        'room_type_full',
        'fias_id',
        'kladr_id',
        'okato',
        'oktmo',
        'unparsed_parts',
    ];
}
