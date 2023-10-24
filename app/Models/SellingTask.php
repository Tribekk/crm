<?php

namespace App\Models;

use App\Models\Bids\Bid;
use App\Models\Casts\SellingTask\CastType;
use App\Models\Casts\SellingTask\CastStatus;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\SellingTaskStatusEnum;
use App\Enums\SellingTaskTypeEnum;
use Carbon\Carbon;

/**
 * @property int                   $id
 * @property SellingTaskStatusEnum $status                    - Статус задачи
 * @property int                   $author_id                 - Автор задачи
 * @property int                   $responsible_id            - Ответственный по задаче (исполнитель)
 * @property string                $title                     - Сообщение/Описание задачи
 * @property string                $message                   - Сообщение/Описание задачи
 * @property SellingTaskTypeEnum   $type                      - Тип задачи (Клиентская/Менеджерская)
 * @property Carbon                $date_planned              - Дата и время, на которое запланировано выполнение задачи
 * @property Carbon|null           $date_finish               - Дата и время выполнения задачи
 * @property string                $subjectable_type
 * @property string                $subjectable_id
 * @property Carbon                $created_at
 * @property Carbon                $updated_at
 *
 * @property-read User             $author                    - Автор задачи
 * @property-read User             $responsible               - Ответственный по задаче
 * @property-read Bid              $subjectable               - Привязка к задаче
 * @property-read Reminders        $reminders                 - Напоминания по задаче
 */
class SellingTask extends Model
{
    use HasFactory, Taggable;

    /**
     * @var string[]
     */
    protected $guarded = [
        'id',
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        'status' => CastStatus::class,
        'type' => CastType::class,
        'date_finish' => 'datetime',
    ];

    /**
     * @return MorphTo
     */
    public function subjectable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return BelongsTo
     */
    public function responsible(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    /**
     * @return MorphMany
     */
    public function reminders(): MorphMany
    {
        return $this->morphMany(Reminders::class, 'subjectable');
    }
}
