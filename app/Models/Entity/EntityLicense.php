<?php

namespace App\Models\Entity;

use App\Models\Casts\CastJsonArray;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer                 $id           ID
 * @property string                 $entity_id    ID организации
 * @property string                  $number       Номер лицензии
 * @property string                  $issuer       Орган, выдавший лицензию
 * @property string                  $source       Ресурс
 * @property \Carbon\Carbon          $date         Дата
 * @property \Carbon\Carbon          $date_start   Дата начала действия лицензии
 * @property \Carbon\Carbon          $date_end     Дата окончания действия лицензии
 * @property string                  $status       Статус лицензии
 * @property array                   $addresses    Адреса
 * @property string                  $activity     Вид деятельности
 * @property array                   $services     Виды деятельности
 * @property boolean                 $is_accepted  Утверждена ли лицензия (соответствует ЕГРЮЛ)
 *
 * @property-read \App\Models\Entity $entity       Принципал
 */
class EntityLicense extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'date_start' => 'date:Y-m-d',
        'date_end' => 'date:Y-m-d',
        'addresses' => CastJsonArray::class,
        'services' => CastJsonArray::class,
    ];

    /**
     * Клиент
     *
     * @return HasOne
     */
    public function entity(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'entity_id');
    }
}
