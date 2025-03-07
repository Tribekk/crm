<?php

namespace App\Modules\Crm\Models;

use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id                     ИД
 * @property string $crm_comment_id         ИД примечания
 * @property string $path                   Пусть к файлу
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class CrmCommentFile extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];
}
