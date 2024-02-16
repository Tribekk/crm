<?php

namespace App\Models\Directories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DirectoryBank
 *
 * Справочник: банки
 *
 * @property string      $id                ID банка
 * @property string|null $code              Код
 * @property string|null $type              Вид
 * @property string|null $full_name         Наименование
 * @property string|null $short_name        Краткое наименование
 * @property string|null $opf               Организационно-правовая форма
 * @property string|null $number            Регистрационный номер
 * @property string|null $suffix            Суфикс регистрационного номера
 * @property Carbon      $registration_date Дата регистрации
 * @property string|null $license_status    Статус лицензии
 * @property string|null $address           Адрес
 * @property string|null $ogrn              ОГРН
 * @property string|null $name              Техническое наименование
 *
 * @package App\Models\Directories
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DirectoryBank extends Model
{
    use HasUuids;

    protected $fillable = [
        'code',
        'type',
        'full_name',
        'short_name',
        'opf',
        'number',
        'suffix',
        'registration_date',
        'license_status',
        'address',
        'ogrn',
        'name',
    ];
}
