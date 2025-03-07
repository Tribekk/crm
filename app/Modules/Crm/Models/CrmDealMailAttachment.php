<?php

namespace App\Modules\Crm\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $crm_deal_mail_id          ИД письма
 * @property string $title                     Наименование приложение
 * @property string $path                      Путь
 */
class CrmDealMailAttachment extends Model
{
    use HasUuids;

    protected $guarded = ['id'];
}
