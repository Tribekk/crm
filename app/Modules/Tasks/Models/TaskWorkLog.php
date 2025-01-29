<?php

namespace App\Modules\Tasks\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;

/**
 * @property string   $id
 * @property string   $user_id
 * @property string   $task_id
 * @property Carbon   $started_at  Дата и время начала рабочей сессии по задаче
 * @property ?Carbon  $finished_at Дата и время окончания рабочей сессии по задаче
 *
 * @property-read int $duration_in_minutes
 * @property-read User $user
 * @property-read Task $task
 */
class TaskWorkLog extends Model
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

    public function getDurationInMinutesAttribute(): int
    {
        if ($this->finished_at === null) {
            return 0;
        }

        return $this->finished_at->diffInMinutes($this->started_at);
    }

    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }
}
