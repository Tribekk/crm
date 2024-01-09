<?php

namespace App\Models\Documents;

use App\Models\Casts\Document\CastDocumentConditions;
use App\Models\Casts\Document\CastDocumentPackageType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property string                $id              ID
 * @property string                $fileable_type   Модель
 * @property string                $fileable_id     ID модели
 * @property string                $hash            Хеш файла
 * @property string                $path            Расположение файла
 * @property string                $name            Наименование файла
 * @property string|null           $title           Заголовок файла
 * @property Carbon                $created_at
 * @property Carbon                $updated_at
 *
 * @property-read BidDocument|null $bidDocument     Документ заявки, которому принадлежит файл
 */
class DocumentFile extends Model
{

    use HasUuids;

    /** @var string[] */
    protected $fillable = [
        'fileable_type',
        'fileable_id',
        'hash',
        'path',
        'name',
        'title',
    ];

    /**
     * @return MorphTo|null
     */
    public function bidDocument(): ?MorphTo
    {
        if ($this->fileable_type !== BidDocument::class) {
            return null;
        }
        return $this->morphTo('fileable');
    }
}
