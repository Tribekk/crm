<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use App\Modules\Tasks\Enums\TaskStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;

/**
 * @property string     $id
 * @property string     $user_id
 * @property string     $task_id
 * @property Carbon     $started_at  Дата и время установки статуса
 * @property ?Carbon    $finished_at Дата и время смены статуса
 * @property TaskStatus $status
 *
 * @property-read User  $user
 * @property-read Task  $task
 */
class TaskStatusLog extends Model
{
    use HasFactory;
    use HasUuids;

    public $timestamps = false;

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * @return int
     */
    public function inSeconds(): int
    {
        return $this->finished_at
            ? $this->finished_at->diffInSeconds($this->started_at)
            : Carbon::now()->diffInSeconds($this->started_at);
    }
}
