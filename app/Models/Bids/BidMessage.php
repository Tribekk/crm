<?php

namespace App\Models\Bids;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Ramsey\Uuid\Uuid;

/**
 * Сообщение в чате заявки
 *
 * @property integer $id ИД
 * @property integer $bid_id ИД заявки
 * @property integer $user_id ИД пользователя - автора сообщения
 * @property string $message_text Текст сообщения
 * @property array $files_attached Прикрепленные файлы
 * @property Carbon $created_at Дата создания
 * @property Carbon $updated_at Дата изменения
 * @property integer $type Composer\Autoload\ClassLoader        Тип сообщения
 * @property boolean $viewed_by_client Просмотрено клиентом (агентом)
 * @property boolean $viewed_by_bank Просмотрено банком
 * @property boolean $viewed_users
 *
 * @property-read User $user Автор сообщения
 * @property-read Bid $bid Заявка
 */
class BidMessage extends Model
{
    use HasUuids, HasFactory;

    protected $guarded = [];

    protected $casts = [
        'files_attached' => 'array',
    ];

    /**
     * Автор сообщения
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getOriginalFileNames(): Collection
    {
        if (empty($this->files_attached)) {
            return collect();
        }
        return collect($this->files_attached)
            ->map(fn($item) => $item['original_name']);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function bid(): BelongsTo
    {
        return $this->belongsTo(Bid::class);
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
