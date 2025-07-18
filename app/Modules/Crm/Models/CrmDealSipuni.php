<?php

namespace App\Modules\Crm\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $sipuni_id                      ИД записи SIPUNI
 * @property string $crm_deal_id                    ИД сделки
 * @property string $type                           Тип
 * @property string $status                         Статус
 * @property Carbon $date                           Дата и время звонка
 * @property string $scheme                         Схема
 * @property string $from                           Откуда
 * @property string $to                             Куда
 * @property string $to_answer                      Кто ответил
 * @property string $from_id                        Кто звонил
 * @property string $to_id                          Кому звонили
 * @property int    $call_duration                  Длительность звонка, сек.
 * @property int    $conversation_duration          Длительность разговора
 * @property int    $response_time                  Время ответа, сек.
 * @property string $label                          Метка
 * @property string $initiator                      Инициатор
 * @property string $path                           Запись звонка
 * @property bool   $is_new_client                  Признак: новый клиент
 *
 * @property-read User $fromUser
 * @property-read User $toUser
 */
class CrmDealSipuni extends Model
{
    use HasUuids;

    protected $table = 'crm_deal_sipuni';

    protected $guarded = ['id'];

    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_id');
    }
}
