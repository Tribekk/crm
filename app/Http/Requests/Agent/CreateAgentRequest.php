<?php

namespace App\Http\Requests\Agent;

use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Models\Agent;
use App\Repository\Agent\Dto\AgentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;

/**
 * Class CreateAgentRequest
 *
 * @property-read   string|null $position
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   array       $entity
 * @property-read   array       $contacts
 *
 * @package App\Http\Requests\Agent
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateAgentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'position' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
            'first_name' => ['nullable', 'string'],
            'middle_name' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'string'],
            'entity' => ['required', 'array'],
            'entity.short_name' => ['nullable', 'string'],
            'entity.inn' => ['nullable', 'string', new InnRule()],
            'entity.kpp' => ['nullable', 'string'],
            'entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'entity.address' => ['nullable', 'string'],
            'entity.bank_account_number' => ['nullable', 'string'],
            'entity.bank_bik' => ['nullable', 'string'],
            'entity.bank_correspondent_account' => ['nullable', 'string'],
            'entity.bank_name' => ['nullable', 'string'],
            'entity.contact_email' => ['nullable', 'string'],
            'entity.contact_phone' => ['nullable', 'string'],
            'entity.contact_site' => ['nullable', 'string'],
            'contacts' => ['nullable', 'array'],
            'contacts.*.id' => ['nullable', 'string'],
            'contacts.*.fio' => ['nullable', 'string'],
            'contacts.*.phone' => ['nullable', 'string'],
            'contacts.*.removable' => ['nullable', 'boolean'],
        ];
    }

    public function toAgentDto(): AgentDto
    {
        $dto = new AgentDto();
        $dto->position = $this->position;
        $dto->last_name = $this->last_name;
        $dto->first_name = $this->first_name;
        $dto->middle_name = $this->middle_name;
        $dto->birth_date = $this->birth_date;
        return $dto;
    }

    public function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->entity['inn'] ?? null;
        $dto->kpp = $this->entity['kpp'] ?? null;
        $dto->ogrn = $this->entity['ogrn'] ?? null;
        $dto->shortName = $this->entity['short_name'] ?? null;
        $dto->address = $this->entity['address'] ?? null;
        $dto->contactEmail = $this->entity['contact_email'] ?? null;
        $dto->contactPhone = $this->entity['contact_phone'] ?? null;
        $dto->contactSite = $this->entity['contact_site'] ?? null;
        $dto->bankName = $this->entity['bank_name'] ?? null;
        $dto->bankBik = $this->entity['bank_bik'] ?? null;
        $dto->bankAccountNumber = $this->entity['bank_account_number'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bank_correspondent_account'] ?? null;
        return $dto;
    }

    public function toContactDtoCollection(): Collection
    {
        $contacts = new Collection();
        foreach (($this->contacts ?? []) as $contact) {
            $dto = new ContactDto();
            $dto->id = $contact['id'] ?? null;
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->removable = $contact['removable'] ?? false;
            $contacts->push($dto);
        }
        return $contacts;
    }
}
