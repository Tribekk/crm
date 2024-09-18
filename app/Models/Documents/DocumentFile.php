<?php

namespace App\Models\Documents;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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
 * @property-read ?Model           $fileable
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

    public function fileable(): MorphTo
    {
        return $this->morphTo('fileable');
    }

    public function bidDocument(): MorphTo
    {
        return $this->morphTo('fileable')
            ->where('fileable_type', BidDocument::class);
    }

    public function basename(): ?string
    {
        if (!$this->path) {
            return null;
        }

        return File::basename($this->path);
    }

    public function remove(): void
    {
        $this->delete();

        if ($this->path && Storage::exists($this->path)) {
            Storage::delete($this->path);
        }
    }
}
