<?php

declare(strict_types=1);

namespace App\Models\Acts;

use App\Models\AgentUser;
use App\Models\Documents\DocumentFile;
use Illuminate\Database\Eloquent\Relations\BelongsTo as BelongsToAlias;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;
use App\Models\Traits\Taggable;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\ChangeModelTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * App\AgentAct
 *
 * @property int                           $id                        ID акта
 * @property int                           $agent_id                  ID агента
 * @property float                         $count                     Кол-во БГ
 * @property float                         $sum                       Сумма БГ
 * @property float                         $commission                Сумма КВ
 * @property float                         $commission_tax            Сумма НДС
 * @property Carbon|null                   $paid_at                   Дата фиксации оплаты
 * @property Carbon                        $date                      Дата акта
 * @property Carbon|null                   $accepted                  временная отметка: когда был принят акт
 * @property Carbon|null                   $created_at
 * @property Carbon|null                   $updated_at
 * @property-read Collection<DocumentFile> $files                     Файлы документа
 *
 * @property-read AgentUser                $agent                     Агент, по которому генерировался акт
 *
 */
class Act extends Model
{
    use HasUuids, ChangeModelTrait, HasFactory, Taggable;

    /**
     * @var string[]
     */
    protected $casts = [
        'count' => 'integer',
        'sum' => 'float',
        'commission' => 'float',
        'commission_tax' => 'float',
        'paid_at' => 'datetime:Y-m-d H:i:s',
        'date' => 'datetime:Y-m-d H:i:s',
        'accepted' => 'datetime:Y-m-d H:i:s',
    ];

    protected $dates = ['date'];
    protected $guarded = ['id'];

    public array $ignoreAcvity = [
        'updated_at',
    ];

    /**
     * Агент
     */
    public function agent(): BelongsToAlias
    {
        return $this->belongsTo(AgentUser::class, 'user_id', 'user_id');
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

    /**
     * @return MorphMany
     */
    public function files(): MorphMany
    {
        return $this->morphMany(DocumentFile::class, 'fileable');
    }

}
