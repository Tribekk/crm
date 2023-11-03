<?php

namespace App\Service\Bid\Dto;

use App\Enum\Bid\Documents\DocumentTypeEnum;
use App\Enums\GenderEnum;
use App\Enums\MaritalStatusEnum;
use App\Models\Base\Address;
use App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO;
use Carbon\Carbon;

class PersonDto
{
    /**
     * Имя
     *
     * @var null|string
     */
    public ?string $first_name = null;
    /**
     * Фамилия
     *
     * @var null|string
     */
    public ?string $last_name = null;
    /**
     * Отчество
     *
     * @var null|string
     */
    public ?string $middle_name = null;
    /**
     * ИНН (у физика его может и не быть)
     *
     * @var null|string
     */
    public ?string $inn = null;
    /**
     * Должность
     *
     * @var null|string
     */
    public ?string $position = null;
    /**
     * Пол
     *
     * @var null|GenderEnum
     * @see GenderEnum
     */
    public ?GenderEnum $gender = null;
    /**
     * Адрес прописки
     *
     * @var null|\App\Models\Base\Address
     */
    public ?Address $address = null;
    /**
     * Фактический адрес
     *
     * @var null|\App\Models\Base\Address
     */
    public ?Address $real_address = null;
    /**
     * Доля %
     *
     * @var \App\Source\Kontur\DTO\CompanyEGRDetails\ShareDTO
     */
    public ShareDTO $share;
    /**
     * Гражданство
     *
     * @var null|string
     */
    public ?string $citizenship = 'Россия';
    /**
     * Дата рождения
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $birth_date = null;
    /**
     * Место рождения
     *
     * @var null|\App\Models\Base\Address
     */
    public ?Address $birth_place = null;
    /**
     * Тип документа удостоверяющего личность
     *
     * @var \App\Enum\Bid\Documents\DocumentTypeEnum
     */
    public DocumentTypeEnum $document_type;
    /**
     * Серия документа удостоверяющего личность
     *
     * @var null|string
     */
    public ?string $document_series = null;
    /**
     * Номер документа удостоверяющего личность
     *
     * @var null|string
     */
    public ?string $document_number = null;
    /**
     * Дата выдачи документа удостоверяющего личность
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $document_date = null;
    /**
     * Дата истечения документа удостоверяющего личность
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $document_expiration_date = null;
    /**
     * Код подразделения, выдавшего документ, подтверждающий право пребывания в РФ
     *
     * @var null|string
     */
    public ?string $document_code = null;
    /**
     * Место, где выдали документ, подтверждающий право пребывания в РФ
     *
     * @var null|string
     */
    public ?string $document_issued = null;
    /**
     * Статус проживания по указанному адресу
     *
     * @var null|string
     */
    public ?string $real_address_status = null;
    /**
     * Имеет долю больше 25%
     *
     * @var bool
     */
    public bool $has_over_25_percent_share = false;
    /**
     * Имеет возможность контролировать любые действия организации
     *
     * @var bool
     */
    public bool $can_control = false;
    /**
     * Имеет возможность оказывать существенное влияние на решения, принимаемые организацией
     *
     * @var bool
     */
    public bool $can_decide = false;
    /**
     * Имеет возможность оказывать существенное влияние на величину дохода организации
     *
     * @var bool
     */
    public bool $can_influence_profit = false;
    /**
     * Имеет возможность воздействовать на принимаемые организацией решения об осуществлении
     * сделок (в том числе несущих кредитный риск (выдача кредитов, гарантий и т.д.), а также финансовых операций
     *
     * @var bool
     */
    public bool $can_influence_decisions = false;
    /**
     * Контактная информация
     *
     * @var null|string
     */
    public ?string $contact_info = null;
    /**
     * Контактная информация (Телефон)
     *
     * @var null|string
     */
    public ?string $contact_phone = null;
    /**
     * Контактная информация (Доп. контактный телефон)
     *
     * @var null|string
     */
    public ?string $contact_phone_secondary = null;
    /**
     * Контактная информация (Email)
     *
     * @var null|string
     */
    public ?string $contact_email = null;
    /**
     * Контактная информация (Сайт)
     *
     * @var null|string
     */
    public ?string $contact_site = null;
    /**
     * Является ли публичным должностным лицом
     *
     * @var bool
     */
    public bool $is_public_person = false;
    /**
     * Является ли родственником по отношению к публичным должностным лицам
     *
     * @var bool
     */
    public bool $is_relative_to_public_person = false;
    /**
     * Является подписантом
     *
     * @var bool
     */
    public bool $is_signer = false;
    /**
     * Является поручителем
     *
     * @var bool
     */
    public bool $is_guarantor = false;
    /**
     * Основание полномочий
     *
     * @var null|string
     */
    public ?string $basis_of_authority = null;
    /**
     * Дата протокола ЕИО
     *
     * @var null|\Carbon\Carbon
     */
    public ?Carbon $eio_protocol_date = null;
    /**
     * Номер протокола ЕИО
     *
     * @var null|string
     */
    public ?string $eio_protocol_number = null;
    /**
     * СНИЛС
     *
     * @var null|string
     */
    public ?string $snils = null;
    /**
     * Данные о доверенности
     *
     * @var null|\App\Service\Bid\DTO\PowerDocumentDto
     */
    public ?PowerDocumentDto $power_document = null;
    /**
     * Данные дожностного лица
     *
     * @var null|\App\Service\Bid\DTO\ExecutiveDto
     */
    public ?ExecutiveDto $executive = null;
    /**
     * Участие в Совете директоров в других организациях
     *
     * @var null|bool
     */
    public ?bool $other_boards_of_directors = false;
    /**
     * Семейное положение
     *
     * @var null|\App\Enums\MaritalStatusEnum
     */
    public ?MaritalStatusEnum $marital_status = null;

    /**
     * @param null|\App\Enums\GenderEnum $value
     *
     * @return void
     */
    public function setGenderAttribute(?GenderEnum $value): void
    {
        if (is_null($value) || is_null($value->value)) {
            return;
        }

        $this->gender = $value;
    }

    /**
     * @param \App\Enum\Bid\Documents\DocumentTypeEnum $value
     *
     * @return void
     */
    public function setDocumentTypeAttribute(DocumentTypeEnum $value): void
    {
        if (is_null($value->getValue())) {
            return;
        }

        $this->document_type = $value;
    }

    /**
     * @param null|\App\Enums\MaritalStatusEnum $value
     *
     * @return void
     */
    public function setMaritalStatusAttribute(?MaritalStatusEnum $value): void
    {
        if (is_null($value) || is_null($value->getValue())) {
            return;
        }

        $this->marital_status = $value;
    }

    /**
     * @param null|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setBirthDateAttribute(?Carbon $value): void
    {
        $this->birth_date = $value;
    }

    /**
     * @param null|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setDocumentDateAttribute(?Carbon $value): void
    {
        $this->document_date = $value;
    }

    /**
     * @param null|\Carbon\Carbon $value
     *
     * @return void
     */
    public function setDocumentExpirationDateAttribute(?Carbon $value): void
    {
        $this->document_expiration_date = $value;
    }

    /**
     * @param string|Carbon|null $value
     *
     * @return void
     */
    public function setEioProtocolDateAttribute(null|string|Carbon $value): void
    {
        if (is_null($value)) {
            return;
        }
        if (is_string($value)) {
            $value = Carbon::parse($value);
        }
        $this->eio_protocol_date = $value;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return (array)$this;
    }
}
