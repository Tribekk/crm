<?php

namespace App\Modules\Crm\Models;

use App\Models\User;
use App\Modules\Crm\Modules\Base\Contracts\HistoryRecordInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * @property string $id
 * @property string $user_id
 * @property string $message
 * @property string $commentable_id
 * @property string $commentable_type
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string|null $created_by
 * @property string|null $updated_by
 *
 * @property ?integer                        $amo_crm_id                       ИД сделки в АМО СРМ
 * @property ?Carbon                         $amo_crm_updated_at               Дата обновления из АМО СРМ
 *
 * @property-read User $user
 * @property-read Collection<CrmCommentFile> $files                            Файлы примечания
 */
class CrmComment extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;

    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(CrmCommentFile::class, 'crm_comment_id')->orderBy('created_at');
    }
}
