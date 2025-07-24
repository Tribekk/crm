<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string  $id              ИД
 * @property ?string $region          Регион
 * @property ?string $postcode        Индекс
 * @property ?string $district        Округ
 * @property ?string $city            Город
 * @property ?string $street          Улица
 * @property ?string $building        Номер дома
 * @property ?string $frame           Корпус
 * @property ?string $room            Помещение/квартира
 */
class Address extends Model
{
    use HasFactory, HasUuids;
}
