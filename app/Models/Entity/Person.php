<?php

namespace App\Models\Entity;

use App\Enum\Bid\Documents\DocumentTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\MaritalStatusEnum;
use App\Enums\PersonTypeEnum;
use App\Models\Base\Address;
use App\Models\Casts\CastJsonObject;
use App\Models\Casts\Common\CastAddress;
use App\Models\Casts\Person\CastDocumentType;
use App\Models\Casts\Person\CastGender;
use App\Models\Casts\Person\CastMaritalStatus;
use App\Models\Casts\Person\CastPersonType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Ramsey\Uuid\Uuid;

/**
 *
 * @property string                $id
 * @property string|null           $first_name                        Имя
 * @property string|null           $last_name                         Фамилия
 * @property string|null           $middle_name                       Отчество
 * @property string|null           $inn                               ИНН
 * @property string|null           $citizenship                       Гражданство
 * @property string|null           $birth_date                        Дата рождения
 * @property Address               $birth_place                       Место рождения
 * @property DocumentTypeEnum      $document_type                     Тип документа удостоверяющего личность
 * @property string|null           $document_series                   Серия документа удостоверяющего личность
 * @property string|null           $document_number                   Номер документа удостоверяющего личность
 * @property string|null           $document_date                     Дата выдачи документа удостоверяющего личность
 * @property string|null           $document_expiration_date          Дата истечения документа удостоверяющего личность
 * @property string|null           $document_code                     Код подразделения, выдавшего документ, подтверждающий право пребывания в РФ
 * @property string|null           $document_issued                   Место, где выдали документ, подтверждающий право пребывания в РФ
 * @property string|null           $position                          Должность
 * @property PersonTypeEnum        $type                              Тип ФЛ
 * @property float                 $share                             Доля %
 * @property Address               $address                           Адрес прописки
 * @property Address               $real_address                      Фактический адрес
 * @property string|null           $real_address_status               Статус проживания по указанному адресу
 * @property ?GenderEnum           $gender                            Пол
 * @property boolean               $has_over_25_percent_share         Имеет долю более 25%
 * @property boolean               $can_control                       Имеет возможность контролировать любые действия организации
 * @property boolean               $can_decide                        Имеет возможность оказывать существенное влияние на решения, принимаемые организацией
 * @property boolean               $can_influence_profit              Имеет возможность оказывать существенное влияние на величину дохода организации
 * @property boolean               $can_influence_decisions           Имеет возможность воздействовать на принимаемые организацией решения об осуществлении
 *           сделок (в том числе несущих кредитный риск (выдача кредитов, гарантий и т.д.), а также финансовых операций
 * @property string|null           $contact_info                      Контактная информация
 * @property string|null           $contact_phone                     Контактная информация (Телефон)
 * @property string|null           $contact_phone_secondary           Контактная информация (Доп. контактный телефон)
 * @property string|null           $contact_email                     Контактная информация (Email)
 * @property string|null           $contact_site                      Контактная информация (Сайт)
 * @property boolean               $is_public_person                  Является ли публичным должностным лицом
 * @property boolean               $is_relative_to_public_person      Является ли родственником по отношению к публичным должностным лицам
 * @property boolean               $is_signer                         Является подписантом
 * @property boolean               $is_guarantor                      Является поручителем
 * @property string|null           $basis_of_authority                Основание полномочий
 * @property string|null           $eio_protocol_date                 Дата протокола ЕИО
 * @property string|null           $eio_protocol_number               Номер протокола ЕИО
 * @property string|null           $snils                             СНИЛС
 * @property object                $power_document                    Данные о доверенности (ключи: number, issue_date, end_date, name)
 * @property object                $executive                         Данные дожностного лица (ключи: fio, position, relationship)
 * @property boolean|null          $other_boards_of_directors         Участие в Совете директоров в других организациях
 * @property MaritalStatusEnum     $marital_status                    Семейное положение
 * @property boolean               $is_real_address_equals_address    Фактический адрес совпадает с адресом прописки
 *
 * @property-read string           $full_name                         Полное ФИО человека
 * @property-read Shareholder      $shareholder                       Если ФЛ является акционером для другого ЮЛ
 * @property-read EntityPerson     $entityPerson                      Связь с pivot таблицей
 */
class Person extends Model
{
    use HasUuids,HasFactory;

    /**
     * @var string[]
     */
    protected $guarded = ['id', 'created_at'];

    protected $casts = [
        'share' => 'float',
        'document_type' => CastDocumentType::class,
        'type' => CastPersonType::class,
        'gender' => GenderEnum::class,
        'birth_place' => CastAddress::class,
        'address' => CastAddress::class,
        'real_address' => CastAddress::class,
        'power_document' => CastJsonObject::class,
        'executive' => CastJsonObject::class,
        'marital_status' => CastMaritalStatus::class,
    ];

    /**
     * @return MorphOne
     */
    public function shareholder(): MorphOne
    {
        return $this->morphOne(Shareholder::class, 'unit');
    }

    /**
     * @return BelongsTo
     */
    public function entityPerson(): BelongsTo
    {
        return $this->belongsTo(EntityPerson::class, 'id', 'person_id');
    }

    /**
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->last_name . ' ' . $this->first_name . ' ' . $this->middle_name);
    }

    /**
     * @return null|bool|void
     */
    public function delete()
    {
        $this->entityPerson()->delete();
        parent::delete();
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
