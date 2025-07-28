<?php

namespace App\Modules\Crm\Modules\Company\Http\Requests;

use App\Enums\FounderTypeEnum;
use App\Helper\Helper;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Models\User;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class UpdateCompanyRequest
 *
 * @property-read   string      $inn
 * @property-read   string      $ogrn
 * @property-read   string      $responsibleUserId
 * @property-read   string|null $sourceAgentContactId
 * @property-read   string|null $sourceAgentId
 * @property-read   string|null $sourceChannel
 * @property-read   string|null $sourceType
 * @property-read   array       $entity
 *
 * @package App\Modules\Crm\Modules\Company\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateCompanyRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'inn' => ['required', 'string', new InnRule()],
            'ogrn' => ['required', 'string', new OgrnRule()],
            'responsibleUserId' => ['required', 'string'],
            'sourceAgentContactId' => ['nullable', 'string'],
            'sourceAgentId' => ['nullable', 'string'],
            'sourceChannel' => ['nullable', 'string', Rule::in(DealSourceChannel::plain())],
            'sourceType' => ['nullable', 'string', Rule::in(DealSourceType::plain())],
            'entity' => ['nullable', 'array'],
            'entity.inn' => ['nullable', 'string', new InnRule()],
            'entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'entity.fullName' => ['nullable', 'string'],
            'entity.address' => ['nullable', 'string'],
            'entity.registrationDate' => ['nullable', 'string'],
            'entity.contactPhone' => ['nullable', 'string'],
            'entity.contactEmail' => ['nullable', 'string'],
            'entity.bankBik' => ['nullable', 'string'],
            'entity.bankAccountNumber' => ['nullable', 'string'],
            'entity.bankName' => ['nullable', 'string'],
            'entity.bankCorrespondentAccount' => ['nullable', 'string'],
            'entity.director' => ['nullable', 'array'],
            'entity.director.position' => ['nullable', 'string'],
            'entity.director.powerDocument' => ['nullable', 'string'],
            'entity.director.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'entity.director.person' => ['nullable', 'array'],
            'entity.director.person.firstName' => ['nullable', 'string'],
            'entity.director.person.lastName' => ['nullable', 'string'],
            'entity.director.person.middleName' => ['nullable', 'string'],
            'entity.director.company' => ['nullable', 'array'],
            'entity.director.company.fullName' => ['nullable', 'string'],
            'entity.director.company.inn' => ['nullable', 'string'],
            'entity.contacts' => ['nullable', 'array'],
            'entity.contacts.*.id' => ['nullable', 'string'],
            'entity.contacts.*.fio' => ['nullable', 'string'],
            'entity.contacts.*.phone' => ['nullable', 'string'],
            'entity.contacts.*.email' => ['nullable', 'string'],
            'entity.founders' => ['nullable', 'array'],
            'entity.founders.*.share' => ['nullable', 'numeric'],
            'entity.founders.*.removable' => ['nullable', 'boolean'],
            'entity.founders.*.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'entity.founders.*.person' => ['nullable', 'array'],
            'entity.founders.*.person.lastName' => ['nullable', 'string'],
            'entity.founders.*.person.firstName' => ['nullable', 'string'],
            'entity.founders.*.person.middleName' => ['nullable', 'string'],
            'entity.founders.*.person.inn' => ['nullable', 'string'],
            'entity.founders.*.person.documentSeries' => ['nullable', 'string'],
            'entity.founders.*.person.documentNumber' => ['nullable', 'string'],
            'entity.founders.*.person.documentCode' => ['nullable', 'string'],
            'entity.founders.*.person.documentIssued' => ['nullable', 'string'],
            'entity.founders.*.person.documentDate' => ['nullable', 'string'],
            'entity.founders.*.person.birthDate' => ['nullable', 'string'],
            'entity.founders.*.company' => ['nullable', 'array'],
            'entity.founders.*.company.fullName' => ['nullable', 'string'],
            'entity.founders.*.company.inn' => ['nullable', 'string'],
            'entity.founders.*.company.country' => ['nullable', 'string'],
            'entity.founders.*.company.oksm' => ['nullable', 'string'],
            'entity.founders.*.company.registrationCode' => ['nullable', 'string'],
            'entity.founders.*.company.registrationAgency' => ['nullable', 'string'],
            'entity.founders.*.company.address' => ['nullable', 'string'],
        ];
    }

    public function toCompanyDto(): CompanyDto
    {
        $dto = new CompanyDto();
        $dto->inn = $this->inn;
        $dto->ogrn = $this->ogrn;
        $dto->responsible_user_id = $this->responsibleUserId;
        $dto->user_id = Auth::user()->id;
        $dto->source_type = DealSourceType::tryFrom($this->sourceType);
        $dto->source_channel = DealSourceChannel::tryFrom($this->sourceChannel);
        $dto->source_agent_id = $this->sourceAgentId;
        $dto->source_agent_contact_id = $this->sourceAgentContactId;
        $dto->entity = $this->toEntityDto();
        return $dto;
    }

    private function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->inn ?? null;
        $dto->ogrn = $this->ogrn ?? null;
        $dto->kpp = $this->entity['kpp'] ?? null;
        $dto->shortName = $this->entity['short_name'] ?? null;
        $dto->fullName = $this->entity['short_name'] ?? null;
        $dto->address = $this->entity['address'] ?? null;
        $dto->registrationDate = $this->entity['registrationDate'] ?? null;
        $dto->contactEmail = $this->entity['contactEmail'] ?? null;
        $dto->contactPhone = Helper::preparePhone($this->entity['contactPhone'] ?? null);
        $dto->bankBik = $this->entity['bankBik'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bankCorrespondentAccount'] ?? null;
        $dto->bankAccountNumber = $this->entity['bankAccountNumber'] ?? null;
        $dto->bankName = $this->entity['bankName'] ?? null;
        $dto->director = $this->entity['director']
            ? (new Hydrator())->create(EntityDirectorDto::class, $this->entity['director'])
            : null;
        $dto->founders = collect($this->entity['founders'] ?? [])->map(function ($founder) {
            return (new Hydrator())->create(EntityFounderDto::class, $founder);
        });
        $dto->contacts = $this->toContactDtoCollection();

        return $dto;
    }

    private function toContactDtoCollection(): Collection
    {
        /** @var User $user */
        $owner = Auth::user();
        $contacts = new Collection();
        foreach (($this->entity['contacts'] ?? []) as $contact) {
            $dto = new ContactDto();
            $dto->id = $contact['id'] ?? null;
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->removable = $contact['removable'] ?? false;
            $dto->ownerId = $owner->id;
            $contacts->push($dto);
        }
        return $contacts;
    }
}
