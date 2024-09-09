<?php

namespace App\Modules\Tasks\Models;

use App\Models\Casts\CastJsonArray;
use App\Models\User;
use App\Modules\Tasks\Enums\EventType;
use App\Modules\Tasks\Enums\TaskStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $message Сообщение
 * @property array $content
 * @property EventType $type Тип события
 * @property string $task_id Идентификатор задачи
 * @property string $user_id Пользователь, сменивший статус
 * @property Carbon $created_at
 *
 * @property-read User $user
 *
 */
class TaskLog extends Model
{
    use HasFactory;
    use HasUuids;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => TaskStatus::class,
        'previous_status' => TaskStatus::class,
        'created_at' => 'datetime',
        'content' => CastJsonArray::class,
        'type' => EventType::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
