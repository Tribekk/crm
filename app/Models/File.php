<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\File as SupportFile;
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
 */
class File extends Model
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

    public function basename(): ?string
    {
        if (!$this->path) {
            return null;
        }
        return SupportFile::basename($this->path);
    }

    public function remove(): void
    {
        $this->delete();

        if ($this->path && Storage::exists($this->path)) {
            Storage::delete($this->path);
        }
    }
}
