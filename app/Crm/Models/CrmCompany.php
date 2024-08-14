<?php

namespace App\Crm\Models;

use App\Crm\Modules\Base\Contracts\EventableInterface;
use App\Crm\Modules\Base\Traits\Eventable;
use App\Models\Casts\CastJsonArray;
use App\Models\Entity\Entity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Crm\Database\Factories\CompanyFactory;
use Illuminate\Support\Collection;

/**
 * @property string $id
 * @property string $entity_id
 * @property string $inn
 * @property string $ogrn
 * @property array $comments Примечания
 * @property array $warnings Проблемы
 * @property array $tags
 *
 * @property-read CrmEntity $entity
 * @property-read Collection<CrmEvent> $events
 */
class CrmCompany extends Model implements EventableInterface
{
    use HasFactory, HasUuids;
    use Eventable;

    protected $guarded = ['id'];

    protected $casts = [
        'comments' => CastJsonArray::class,
        'warnings' => CastJsonArray::class,
        'tags' => CastJsonArray::class,
    ];

    public function entity(): BelongsTo
    {
        return $this->belongsTo(CrmEntity::class);
    }

    protected static function newFactory(): Factory
    {
        return CompanyFactory::new();
    }


}
