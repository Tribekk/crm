<?php

namespace App\Models;

use App\Enums\Document\DocumentGeneratorMethodEnum;
use App\Enums\Document\DocumentPackageEnum;
use App\Enums\OPFEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Class DocumentGenerator
 *
 * @property string                      $id
 * @property string                      $title                            Наименование генератора
 * @property string                      $document_id                      ИД документа
 * @property string                      $generator                        Генератор (класс для генерации)
 * @property string|null                 $template                         Шаблон
 * @property int                         $priority                         Приоритет (сортировка в списке)
 * @property DocumentGeneratorMethodEnum $method                           Способ генерации
 * @property Carbon                      $created_at
 * @property Carbon                      $updated_at
 *
 * @property OPFEnum|null                $rule_legal_form                  Правило: организационно правовая форма заказчика
 * @property string|null                 $rule_organization                Правило: наша организация
 * @property DocumentPackageEnum|null    $rule_package                     Правило: пакет документов
 *
 * @property-read Document               $document                         Документ
 * @property-read Collection             $objects                          Документы, сгенерированные по этому правилу
 *
 * @package App\Models
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class DocumentGenerator extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'document_generators';

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'rule_legal_form' => OPFEnum::class,
        'method' => DocumentGeneratorMethodEnum::class,
        'rule_package' => DocumentPackageEnum::class,
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    /**
     * Документы, сгенерированные по этому правилу
     *
     * @return HasMany
     */
    public function objects(): HasMany
    {
        $object = new $this->document->object();
        return $this->hasMany($object::class, 'document_generator_id', 'id');
    }
}
