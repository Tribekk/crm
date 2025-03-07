<?php

namespace App\Modules\Crm\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string                                 $id
 * @property string                                 $mail_id                   ИД email
 * @property string                                 $crm_deal_id               ИД сделки
 * @property string                                 $from                      Отправитель
 * @property string                                 $to                        Получатель
 * @property ?Carbon                                $date                      Дата письма
 * @property ?string                                $subject                   Тема
 * @property ?string                                $body                      Содержимое
 *
 * @property-read Collection<CrmDealMailAttachment> $attachments               Вложения
 */
class CrmDealMail extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    public function attachments(): HasMany
    {
        return $this->hasMany(CrmDealMailAttachment::class, 'crm_deal_mail_id', 'id');
    }
}
