<?php

namespace App\Modules\Tasks\Models;

use App\Models\TaskType;
use App\Models\Traits\EventableModel;
use App\Models\User;
use App\Modules\Crm\Models\CrmComment;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Base\Traits\Commentable;
use App\Modules\History\Contracts\HistoryRecordInterface;
use App\Modules\Tasks\Enums\TaskStatus;
use Carbon\Carbon;
use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;

/**
 * @property string                         $id
 * @property TaskStatus                     $status                        Статус задачи
 * @property string                         $type_id                       Идентификатор типа задачи
 * @property string                         $title                         Заголовок задачи
 * @property string                         $message                       Сообщение/Описание задачи
 * @property string                         $author_id                     Автор задачи
 * @property string                         $author_leader_id              Руководитель автора задачи
 * @property string                         $responsible_id                Ответственный по задаче
 * @property string                         $responsible_curator_id        Куратор ответственного по задаче
 * @property bool                           $is_viewed_by_responsible_user Была просмотрена исполнителем
 * @property bool                           $is_viewed_by_author           Была просмотрена автором
 *
 * @property Carbon                         $planned_date                  Запланированные дата и время задачи
 * @property ?Carbon                        $planned_start_date            Плановое время взятия задачи в работу
 * @property ?Carbon                        $start_date                    Дата и время начала работы
 * @property ?Carbon                        $planned_finish_date           Плановое время исполнения задачи
 * @property ?Carbon                        $finish_date                   Дата и время выполнения задачи
 * @property ?Carbon                        $responsible_date              Дата и время, когда задача была поставлена конкретному исполнителю
 * @property Carbon                         $created_at
 * @property Carbon                         $updated_at
 * @property ?int                           $estimate_in_minutes           Оценка задачи в минутах
 * @property array                          $user_chain                    Пользователи, которые участвуют в работе с задачей
 * @property bool                           $has_error                     Признак: есть ошибка
 * @property bool                           $is_urgency                    Признак: срочная
 *
 * @property string                         $taskable_id
 * @property string                         $taskable_type
 *
 * @property ?integer                       $amo_crm_id                    ИД задачи в АМО СРМ
 * @property ?Carbon                        $amo_crm_updated_at            Дата обновления из АМО СРМ
 * @property ?Carbon                        $message_updated_at            Дата обновления текста задачи
 *
 * @property-read User                      $author
 * @property-read User                      $authorLeader
 * @property-read User                      $responsibleUser
 * @property-read User                      $responsibleCuratorUser
 * @property-read TaskType                  $type
 * @property-read Model                     $taskable
 * @property-read CrmDeal                   $deal
 * @property-read Collection<TaskLog>       $logs
 * @property-read Collection<CrmComment>    $comments
 * @property-read Collection<TaskStatusLog> $executingLogs
 * @property-read TaskTime                  $times
 */
class Task extends Model implements HistoryRecordInterface
{
    use HasFactory, HasUuids;
    use EventableModel;
    use Commentable;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => TaskStatus::class,
        'planned_date' => 'datetime',
        'finish_date' => 'datetime',
        'planned_finish_date' => 'datetime',
        'start_date' => 'datetime',
        'planned_start_date' => 'datetime',
        'responsible_date' => 'datetime',
        'user_chain' => 'array',
        'has_error' => 'bool',
        'is_urgency' => 'bool',
        'message_updated_at' => 'datetime',
    ];

    protected static function newFactory(): Factory
    {
        return TaskFactory::new();
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function authorLeader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_leader_id');
    }

    public function responsibleUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_id');
    }

    public function responsibleCuratorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsible_curator_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(TaskType::class, 'type_id');
    }

    public function taskable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }

    public function deal(): HasOne
    {
        return $this->hasOne(CrmDeal::class, 'id', 'taskable_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TaskLog::class);
    }

    public function markViewedBy(User $user): static
    {
        if ($this->responsible_id === $user->id) {
            $this->is_viewed_by_responsible_user = true;
        }

        if ($this->author_id === $user->id) {
            $this->is_viewed_by_author = true;
        }

        return $this;
    }

    public function markNonViewedBy(User $user): static
    {
        if ($this->responsible_id === $user->id) {
            $this->is_viewed_by_responsible_user = false;
        }

        if ($this->author_id === $user->id) {
            $this->is_viewed_by_author = false;
        }

        return $this;
    }

    public function hasEstimate(): bool
    {
        return $this->estimate_in_minutes !== null;
    }

    public function useEstimate(): bool
    {
        return $this->responsibleUser && $this->responsibleUser->hasPermissionTo('task.useEstimate');
    }

    public function lastUserIdInChain(): string
    {
        return $this->user_chain[count($this->user_chain) - 1];
    }

    public function getTimeSpentInMinutes(): int
    {
        return round(($this->times->time_spent ?? 0) / 60);
    }

    public function getCountedTimeSpentInMinutes(): int
    {
        return round(($this->times->counted ?? 0) / 60);
    }

    /**
     * Оставшееся время на выполнение задачи:
     * Оценочное время за вычетом уже потраченного на выполнение времени
     *
     * @return int|null
     */
    public function getRestEstimateInMinutes(): int|null
    {
        if (empty($this->estimate_in_minutes)) {
            return null;
        }
        return $this->estimate_in_minutes - $this->getTimeSpentInMinutes();
    }

    public function executingLogs(): HasMany
    {
        return $this->hasMany(TaskStatusLog::class)
            ->where('user_id', $this->responsible_id)
            ->where('status', TaskStatus::EXECUTING->value);
    }

    public function getExecutingTimesInSeconds()
    {
        return $this->executingLogs->map(function (TaskStatusLog $log) {
            return $log->finished_at
                ? $log->finished_at->diffInSeconds($log->started_at)
                : Carbon::now()->diffInSeconds($log->started_at);
        })->sum();
    }

    /**
     * Калькуляция затраченного времени
     *
     * @return HasOne
     */
    public function times(): HasOne
    {
        return $this->hasOne(TaskTime::class);
    }
}
