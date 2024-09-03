<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Ramsey\Uuid\Uuid;

/**
 * @property string $id
 * @property string $storagable_id
 * @property string $storagable_type
 * @property ?string $user_id Пользователь, владеющий хранилищем
 * @property Carbon $created_at
 *
 * @property-read ?Model $storagable
 * @property-read ?User $user
 *
 */
class FileCloudRecord extends Model
{
    use HasFactory;
    use HasUuids;

    public $timestamps = false;

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function isPersonal(): bool
    {
        return $this->user_id !== null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function storagable(): MorphTo
    {
        return $this->morphTo(__FUNCTION__);
    }

    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }
}
