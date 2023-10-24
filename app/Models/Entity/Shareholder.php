<?php

namespace App\Models\Entity;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\JSONStructures\Shareholder\Share;
use App\Models\Casts\Person\CastShare;
use Ramsey\Uuid\Uuid;

/**
 * @property int                $id
 * @property int                $entity_id              ID принципала
 * @property int                $shareholder_id         ID акционера в связанной таблице через shareholder_type
 * @property string             $shareholder_type       Модель с которой связан акционер. Person либо Entity
 * @property Share              $share                  Информация о доле акционера
 * @property boolean            $is_resident            Является ли резидетном РФ
 *
 * @property-read Entity        $entity                 Принципал
 * @property-read null|Person|Entity $unit                   ФЛ либо ЮЛ
 *
 */
class Shareholder extends Model
{
    use HasUuids, HasFactory;

    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = [
        'share' => CastShare::class,
    ];

    /**
     * @return BelongsTo
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    /**
     * @return MorphTo
     */
    public function unit(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'shareholder_type', 'shareholder_id');
    }

    /**
     * @return null|bool
     * @throws \Exception
     */
    public function delete(): ?bool
    {
        $this->unit()->delete();
        return parent::delete();
    }

    /**
     * @return bool
     */
    public function isEntity(): bool
    {
        return $this->unit instanceof Entity;
    }

    /**
     * @return bool
     */
    public function isPerson(): bool
    {
        return $this->unit instanceof Person;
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
