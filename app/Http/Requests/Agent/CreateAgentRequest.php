<?php

namespace App\Http\Requests\Agent;

use App\Enums\AgentCategoryEnum;
use App\Enums\PartnerTypeEnum;
use App\Enums\PlatformEnum;
use App\Helper\Address\AddressHelper;
use App\Http\Dto\Address\AddressDto;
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
            'type' => ['required', 'string', Rule::in(PartnerTypeEnum::plain())],
            'platform' => ['nullable', 'string', Rule::in(PlatformEnum::plain())],
            'category' => ['nullable', 'string', Rule::in(AgentCategoryEnum::plain())],
            'entities' => ['nullable', 'array'],
            'entities.*.id' => ['nullable', 'string'],
            'entities.*.shortName' => ['nullable', 'string'],
            'entities.*.inn' => ['nullable', 'string', new InnRule()],
            'entities.*.kpp' => ['nullable', 'string'],
            'entities.*.ogrn' => ['nullable', 'string', new OgrnRule()],
            'entities.*.address' => ['nullable', 'string'],
            'entities.*.addressData' => ['nullable', 'array'],
            'entities.*.bankAccountNumber' => ['nullable', 'string'],
            'entities.*.bankBik' => ['nullable', 'string'],
            'entities.*.bankCorrespondentAccount' => ['nullable', 'string'],
            'entities.*.bankName' => ['nullable', 'string'],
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
        $dto->category = AgentCategoryEnum::tryFrom($this->category);
        $dto->position = $this->position;
        $dto->name = $this->name;
        $dto->last_name = $this->last_name;
        $dto->first_name = $this->first_name;
        $dto->middle_name = $this->middle_name;
        $dto->contact_email = $this->contact_email;
        $dto->contact_phone = $this->contact_phone;
        $dto->birth_date = $this->birth_date;
        $dto->managers = collect($this->managers ?? [])->map(fn($manager) => $manager['id'])->toArray();
        $dto->entities = collect($this->entities ?? [])->map(fn($entity) => $this->toEntityDto($entity))->toArray();
        return $dto;
    }

    public function toEntityDto(mixed $entity): EntityDto
    {
        $dto = new EntityDto();
        $dto->id = $entity['id'] ?? null;
        $dto->inn = $entity['inn'] ?? null;
        $dto->kpp = $entity['kpp'] ?? null;
        $dto->ogrn = $entity['ogrn'] ?? null;
        $dto->shortName = $entity['shortName'] ?? null;
        $dto->fullName = $entity['shortName'] ?? null;
        $dto->address = $entity['address'] ?? null;
        $dto->addressData = $this->toAddressDto($entity);
        $dto->bankName = $entity['bankName'] ?? null;
        $dto->bankBik = $entity['bankBik'] ?? null;
        $dto->bankAccountNumber = $entity['bankAccountNumber'] ?? null;
        $dto->bankCorrespondentAccount = $entity['bankCorrespondentAccount'] ?? null;
        $dto->removable = $entity['removable'] ?? false;
        return $dto;
    }

    public function toAddressDto(mixed $entity): AddressDto
    {
        $dto = new AddressDto();
        $dto->id = $entity['addressData']['id'] ?? null;
        $dto->region = $entity['addressData']['region'] ?? null;
        $dto->district = $entity['addressData']['district'] ?? null;
        $dto->postcode = $entity['addressData']['postcode'] ?? null;
        $dto->city = $entity['addressData']['city'] ?? null;
        $dto->street = $entity['addressData']['street'] ?? null;
        $dto->building = $entity['addressData']['building'] ?? null;
        $dto->frame = $entity['addressData']['frame'] ?? null;
        $dto->room = $entity['addressData']['room'] ?? null;

        if (!$dto->isEmpty()) {
            return $dto;
        }
        return AddressHelper::parse($entity['address']);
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
