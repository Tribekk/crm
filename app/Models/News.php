<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;

/**
 * Новость
 *
 * @property integer    $id               ID
 * @property string|int $user_id          ID пользователя
 * @property string|int $type             Тип новости
 * @property string|int $title            Заголовок
 * @property array|int  $banners          Банера
 * @property string|int $delay            Длина показа новости
 * @property string|int $number_views     Количество просмотров
 * @property string     $start_at         Дата начала показа новости
 * @property string     $end_at           Дата окончания показа новости
 * @property string     $created_at       Дата создания новости
 *
 * @property-read User  $author
 *
 * @package App\Models
 */
class News extends Model
{
    use HasUuids, HasFactory;

    protected $casts = [
        'banners' => 'object',
    ];

    /** @var string[] */
    protected $guarded = ['id'];

    /**
     * Автор
     *
     * @return BelongsTo
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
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
