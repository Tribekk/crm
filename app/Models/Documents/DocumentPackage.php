<?php

namespace App\Models\Documents;

use App\Enums\Document\DocumentPackageTypeEnum;
use App\Models\Casts\Document\CastDocumentConditions;
use App\Models\Casts\Document\CastDocumentPackageType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * @property string                  $id                                  ID
 * @property int|null                $contract_type                       Тип продукта
 * @property DocumentPackageTypeEnum $type                                Тип пакета документа
 * @property string                  $name                                Наименование документа (техническое)
 * @property string                  $title                               Наименование документа
 * @property string                  $description                         Описание документа
 * @property boolean                 $is_required                         Признак: документ обязателен
 * @property string                  $section                             Раздел для документа внутри пакета
 * @property string                  $template                            Шаблон для генерации документа
 * @property Collection              $conditions_read                     Правила для разрешения видеть документ
 * @property Collection              $conditions_write                    Правила для разрешения изменять документ
 * @property Collection              $conditions_sign                     Правила для разрешения подписывать документ
 * @property int                     $sort                                Сортировка
 * @property boolean                 $is_individual                       Признак: документ запрошен вручную
 */
class DocumentPackage extends Model
{
    use HasUuids;

    /** @var string[] */
    protected $fillable = [
        'contract_type',
        'type',
        'name',
        'title',
        'description',
        'is_required',
        'section',
        'template',
        'conditions_read',
        'conditions_write',
        'conditions_sign',
        'sort',
        'is_individual',
    ];

    protected $casts = [
        'contract_type' => 'integer',
        'type' => CastDocumentPackageType::class,
        'is_required' => 'bool',
        'conditions_read' => CastDocumentConditions::class,
        'conditions_write' => CastDocumentConditions::class,
        'conditions_sign' => CastDocumentConditions::class,
        'sort' => 'integer',
        'is_individual' => 'bool',
    ];
}
