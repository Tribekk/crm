<?php

namespace App\Http\Requests\Agent;

use App\Enums\PartnerTypeEnum;
use App\Enums\PlatformEnum;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Models\User;
use App\Repository\Agent\Dto\AgentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class CreateAgentRequest
 *
 * @property-read   string      $type
 * @property-read   string|null $position
 * @property-read   string|null $platform
 * @property-read   string|null $name
 * @property-read   string|null $last_name
 * @property-read   string|null $first_name
 * @property-read   string|null $middle_name
 * @property-read   string|null $birth_date
 * @property-read   string|null $contact_email
 * @property-read   string|null $contact_phone
 * @property-read   string|null $contact_site
 * @property-read   array       $entity
 * @property-read   array|null  $contacts
 * @property-read   array|null  $managers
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
            'name' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
            'first_name' => ['nullable', 'string'],
            'middle_name' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'string'],
            'contact_phone' => ['nullable', 'string'],
            'contact_site' => ['nullable', 'string'],
            'type' => ['required', 'string', Rule::in(PartnerTypeEnum::plain())],
            'platform' => ['nullable', 'string', Rule::in(PlatformEnum::plain())],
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
            'contacts' => ['nullable', 'array'],
            'contacts.*.id' => ['nullable', 'string'],
            'contacts.*.fio' => ['nullable', 'string'],
            'contacts.*.phone' => ['nullable', 'string'],
            'contacts.*.removable' => ['nullable', 'boolean'],
            'managers' => ['nullable', 'array'],
            'managers.*.id' => ['nullable', 'string'],
            'managers.*.fio' => ['nullable', 'string'],
        ];
    }

    public function toAgentDto(): AgentDto
    {
        $dto = new AgentDto();
        $dto->type = PartnerTypeEnum::from($this->type);
        $dto->platform = PlatformEnum::tryFrom($this->platform);
        $dto->position = $this->position;
        $dto->name = $this->name;
        $dto->last_name = $this->last_name;
        $dto->first_name = $this->first_name;
        $dto->middle_name = $this->middle_name;
        $dto->contact_email = $this->contact_email;
        $dto->contact_phone = $this->contact_phone;
        $dto->contact_site = $this->contact_site;
        $dto->birth_date = $this->birth_date;
        $dto->managers = collect($this->managers ?? [])->map(fn($manager) => $manager['id'])->toArray();
        return $dto;
    }

    public function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->entity['inn'] ?? null;
        $dto->kpp = $this->entity['kpp'] ?? null;
        $dto->ogrn = $this->entity['ogrn'] ?? null;
        $dto->shortName = $this->entity['short_name'] ?? null;
        $dto->fullName = $this->entity['short_name'] ?? null;
        $dto->address = $this->entity['address'] ?? null;
        $dto->contactEmail = $this->contact_email ?? null;
        $dto->contactPhone = $this->contact_phone ?? null;
        $dto->contactSite = $this->contact_site ?? null;
        $dto->bankName = $this->entity['bank_name'] ?? null;
        $dto->bankBik = $this->entity['bank_bik'] ?? null;
        $dto->bankAccountNumber = $this->entity['bank_account_number'] ?? null;
        $dto->bankCorrespondentAccount = $this->entity['bank_correspondent_account'] ?? null;
        return $dto;
    }

    public function toContactDtoCollection(): Collection
    {
        /** @var User $user */
        $owner = Auth::user();
        $contacts = new Collection();
        foreach (($this->contacts ?? []) as $contact) {
            $dto = new ContactDto();
            $dto->id = $contact['id'] ?? null;
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->ownerId = $owner->id;
            $dto->removable = $contact['removable'] ?? false;
            $contacts->push($dto);
        }
        return $contacts;
    }
}
