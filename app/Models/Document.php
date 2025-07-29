<?php

namespace App\Models;

use App\Enums\Document\DocumentGeneratorMethodEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Class DocumentEnum
 *
 * @property string                             $id
 * @property string                             $object             Объект (модель, в которой хранятся сами документы)
 * @property string                             $type               Тип
 * @property string                             $title              Заголовок
 * @property int                                $priority           Приоритет (для сортировки в списке)
 * @property DocumentGeneratorMethodEnum        $method             Способ генерации
 * @property string|null                        $after_document_id  Для способа генерации "AFTER" - ИД связанного документа
 * @property boolean                            $rule_framework_agreement  Правило: если нет рамочного договора
 * @property Carbon                             $created_at
 * @property Carbon                             $updated_at
 *
 * @property-read Collection<DocumentGenerator> $generators         Список генераторов
 * @property-read Collection                    $objects            Загруженные/сгенерированные документы
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class Document extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var Collection|mixed
     */
    public Collection $items;

    protected $table = 'documents';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'method' => DocumentGeneratorMethodEnum::class,
        'rule_framework_agreement' => 'boolean',
    ];

    /**
     * @return HasMany
     */
    public function generators(): HasMany
    {
        return $this->hasMany(DocumentGenerator::class, 'document_id', 'id');
    }

    /**
     * Загруженные/сгенерированные документы
     *
     * @return HasMany
     */
    public function objects(): HasMany
    {
        $object = new $this->object();
        return $this->hasMany($object::class, 'document_id', 'id');
    }

    /**
     * Загруженные/сгенерированные документы для определенной сущности
     *
     * @param mixed  $key
     * @param string $column
     *
     * @return Collection
     */
    public function items(mixed $key, string $column = 'id'): Collection
    {
        return $this->objects()->where($column, $key)->get();
    }
}
