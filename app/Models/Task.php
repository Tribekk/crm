<?php

namespace App\Models;

use App\Enums\Tasks\TaskStatus;
use App\Models\Traits\EventableModel;
use Carbon\Carbon;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property TaskStatus $status Статус задачи
 * @property string $type_id Идентификатор типа задачи
 * @property string $title Заголовок задачи
 * @property string $message Сообщение/Описание задачи
 * @property string $author_id Автор задачи
 * @property string $responsible_id Ответственный по задаче
 * @property Carbon $planned_date Запланированные дата и время задачи
 * @property ?Carbon $finish_date Дата и время выполнения задачи
 * @property ?Carbon $start_date Дата и время начала работы
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @property string $taskable_id
 * @property string $taskable_type
 *
 * @property-read User $author
 * @property-read User $responsibleUser
 * @property-read TaskType $type
 */
class Task extends Model
{
    use HasFactory, HasUuids;
    use EventableModel;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => TaskStatus::class,
        'planned_date' => 'datetime',
        'finish_date' => 'datetime',
        'start_date' => 'datetime',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(TaskType::class, 'type_id');
    }

    protected static function newFactory(): Factory
    {
        return TaskFactory::new();
    }
}
