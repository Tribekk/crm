<?php

namespace App\Models;

use App\Models\Bids\Bid;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Ramsey\Uuid\Uuid;

/**
 *
 * Заметки
 *
 * @property integer   $id                 ID
 * @property string    $subject_type       Тип внешней связи
 * @property string       $subject_id         ID внешней связи
 * @property string       $user_id            ID пользователя, оставившего комментарий
 * @property string    $note               Сообщение
 * @property string    $created_at         Дата создания
 *
 * @property-read User $user               Пользователь, оставивший комментарий
 *
 */
class ModelNote extends Model
{
    use HasUuids, HasFactory;

    public const NOTE_TYPES = [
        'bid' => Bid::class,
        'task' => SellingTask::class,
    ];

    /** @var string[] */
    protected $guarded = ['id'];

    protected $fillable = [
        'subject_type',
        'subject_id',
        'user_id',
        'note',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function subjectable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Generate a new UUID for the model.
     */
    public function newUniqueId(): string
    {
        return Uuid::uuid7()->toString();
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['id'];
    }
}
