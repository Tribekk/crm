<?php

namespace App\Modules\Crm\Modules\Company\Http\Requests;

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
            'entity.fullName' => ['nullable', 'string'],
            'entity.shortName' => ['nullable', 'string'],
            'entity.inn' => ['nullable', 'string', new InnRule()],
            'entity.kpp' => ['nullable', 'string'],
            'entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'entity.address' => ['nullable', 'string'],
            'entity.registrationDate' => ['nullable', 'string'],
            'entity.contactPhone' => ['nullable', 'string'],
            'entity.contactEmail' => ['nullable', 'string'],
            'entity.contactSite' => ['nullable', 'string'],
            'entity.contacts' => ['nullable', 'array'],
            'entity.contacts.*.id' => ['nullable', 'string'],
            'entity.contacts.*.fio' => ['nullable', 'string'],
            'entity.contacts.*.phone' => ['nullable', 'string'],
            'entity.contacts.*.email' => ['nullable', 'string'],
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
        $dto->contactSite = $this->entity['contactSite'] ?? null;
        $dto->bankBik = $this->entity['bankBik'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bankCorrespondentAccount'] ?? null;
        $dto->bankAccountNumber = $this->entity['bankAccountNumber'] ?? null;
        $dto->bankName = $this->entity['bankName'] ?? null;
        $dto->director = $this->toEntityDirectorDto();
        $dto->founders = $this->toFounderDtoCollection();
        $dto->contacts = $this->toContactDtoCollection();

        return $dto;
    }

    private function toEntityDirectorDto(): EntityDirectorDto
    {
        $director = new EntityDirectorDto();
        $director->firstName = $this->entity['director']['firstName'];
        $director->lastName = $this->entity['director']['lastName'];
        $director->middleName = $this->entity['director']['middleName'];
        $director->position = $this->entity['director']['position'];
        $director->powerDocument = $this->entity['director']['powerDocument'];
        return $director;
    }

    private function toFounderDtoCollection(): Collection
    {
        $founders = new Collection();
        foreach (($this->entity['founders'] ?? []) as $founder) {
            $founderDto = new EntityFounderDto();
            $founderDto->lastName = $founder['lastName'];
            $founderDto->firstName = $founder['firstName'];
            $founderDto->middleName = $founder['middleName'];
            $founderDto->inn = $founder['inn'];
            $founderDto->documentSeries = $founder['documentSeries'];
            $founderDto->documentNumber = $founder['documentNumber'];
            $founderDto->documentCode = $founder['documentCode'];
            $founderDto->documentIssued = $founder['documentIssued'];
            $founderDto->documentDate = Helper::prepareDate($founder['documentDate'] ?? null);
            $founderDto->share = $founder['share'];
            $founderDto->removable = $founder['removable'] ?? false;
            $founders->push($founderDto);
        }
        return $founders;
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
