<?php

namespace App\Models;

use App\Enums\PersonDocumentTypeEnum;
use App\Models\Casts\Person\CastDocumentType;
use App\Models\Entity\EntityDirector;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Ramsey\Uuid\Uuid;

/**
 *
 * @property string                 $id
 * @property string|null            $first_name                        Имя
 * @property string|null            $last_name                         Фамилия
 * @property string|null            $middle_name                       Отчество
 * @property string|null            $inn                               ИНН
 * @property string|null            $citizenship                       Гражданство
 * @property Carbon|null            $birth_date                        Дата рождения
 * @property string|null            $birth_place                       Место рождения
 * @property PersonDocumentTypeEnum $document_type                     Тип документа удостоверяющего личность
 * @property string|null            $document_series                   Серия документа удостоверяющего личность
 * @property string|null            $document_number                   Номер документа удостоверяющего личность
 * @property Carbon|null            $document_date                     Дата выдачи документа удостоверяющего личность
 * @property string|null            $document_expiration_date          Дата истечения документа удостоверяющего личность
 * @property string|null            $document_code                     Код подразделения, выдавшего документ, подтверждающий право пребывания в РФ
 * @property string|null            $document_issued                   Место, где выдали документ, подтверждающий право пребывания в РФ
 * @property string|null            $address                           Адрес прописки
 * @property string|null            $power_document                    Документ, подтверждающий полномочия
 * @property ?int                   $amo_crm_id
 *
 * @property-read string            $full_name                         Полное ФИО человека
 */
class Person extends Model
{
    use HasUuids, HasFactory;

    protected $table = 'persons';

    /**
     * @var string[]
     */
    protected $guarded = ['id', 'created_at'];

    protected $casts = [
        'document_type' => CastDocumentType::class,
        'document_date' => 'datetime:Y-m-d',
        'birth_date' => 'datetime:Y-m-d',
    ];

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->last_name . ' ' . $this->first_name . ' ' . $this->middle_name);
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
