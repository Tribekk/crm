<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Enums\FounderTypeEnum;
use App\Helper\Address\AddressHelper;
use App\Helper\Helper;
use App\Http\Dto\Address\AddressDto;
use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Http\Rules\InnRule;
use App\Http\Rules\OgrnRule;
use App\Models\User;
use App\Modules\Crm\Enums\DealAgentPaymentStatus;
use App\Modules\Crm\Enums\DealClientType;
use App\Modules\Crm\Enums\DealCustomerType;
use App\Modules\Crm\Enums\DealIssuedChannel;
use App\Modules\Crm\Enums\DealProductPurpose;
use App\Modules\Crm\Enums\DealProductType;
use App\Modules\Crm\Enums\DealProfileType;
use App\Modules\Crm\Enums\DealSourceChannel;
use App\Modules\Crm\Enums\DealSourceType;
use App\Modules\Crm\Models\CrmDeal;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CommissionDto;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\CurrentUser;
use App\Modules\Crm\Modules\Deal\Dto\SaveDeal\SaveDealDto;
use Carbon\Carbon;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class CreateDealRequest
 *
 * @property-read CrmDeal $deal
 *
 * @package App\Modules\Crm\Modules\Deal\Http\Requests\Deal
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateDealRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'plannedDate' => ['nullable', 'string'],
            'paidFor' => ['nullable', 'string'],
            'preliminaryBudget' => ['nullable', 'numeric'],
            'execSum' => ['nullable', 'numeric'],
            'creditSum' => ['nullable', 'numeric'],
            'budgetCompany' => ['nullable', 'numeric'],
            'clientType' => ['nullable', 'string', Rule::in(DealClientType::plain())],
            'productType' => ['nullable', 'string', Rule::in(DealProductType::plain())],
            'productPurpose' => ['nullable', 'string', Rule::in(DealProductPurpose::plain())],
            'sourceType' => ['nullable', 'string', Rule::in(DealSourceType::plain())],
            'sourceChannel' => ['nullable', 'string', Rule::in(DealSourceChannel::plain())],
            'refusalReason' => ['nullable', 'string'],
            'responsibleUser.id' => ['required', 'string', 'exists:users,id'],
            'manager.id' => ['nullable', 'string', 'exists:users,id'],
            'department.id' => ['nullable', 'string', 'exists:departments,id'],
            'hasBeenInAnalytics' => ['boolean'],
            'issuedChannel' => ['nullable', 'string', Rule::in(DealIssuedChannel::plain())],
            'issuedBank' => ['nullable', 'string'],
            'profileType' => ['nullable', 'string', Rule::in(DealProfileType::plain())],
            'customerType' => ['nullable', 'string'],
            'warrantyEndDate' => ['nullable', 'string'],
            'purchaseNumber' => ['nullable', 'string'],
            'purchaseLink' => ['nullable', 'string'],
            'purchaseContractNumber' => ['nullable', 'string'],
            'accountingComment' => ['nullable', 'string'],
            'accountingPackage' => ['nullable', 'string'],
            'contacts' => ['nullable', 'array'],
            'beneficiary' => ['required', 'array'],
            'beneficiary.fullName' => ['nullable', 'string'],
            'beneficiary.inn' => ['nullable', 'string'],
            'beneficiary.kpp' => ['nullable', 'string'],
            'beneficiary.ogrn' => ['nullable', 'string'],
            'procurementObject' => ['nullable', 'string'],
            'commission' => ['required', 'array'],
            'commission.rate' => ['nullable', 'numeric'],
            'commission.commission' => ['nullable', 'numeric'],
            'commission.budgetCompany' => ['nullable', 'numeric'],
            'commission.budget' => ['nullable', 'numeric'],
            'commission.budgetPaidFor' => ['nullable', 'string'],
            'company' => ['nullable', 'array'],
            'company.entity' => ['required', 'array'],
            'company.entity.inn' => ['nullable', 'string', new InnRule()],
            'company.entity.ogrn' => ['nullable', 'string', new OgrnRule()],
            'company.entity.fullName' => ['nullable', 'string'],
            'company.entity.address' => ['nullable', 'string'],
            'company.entity.addressData' => ['nullable', 'array'],
            'company.entity.registrationDate' => ['nullable', 'string'],
            'company.entity.contactPhone' => ['nullable', 'string'],
            'company.entity.contactEmail' => ['nullable', 'string'],
            'company.entity.bankBik' => ['nullable', 'string'],
            'company.entity.bankAccountNumber' => ['nullable', 'string'],
            'company.entity.bankName' => ['nullable', 'string'],
            'company.entity.bankCorrespondentAccount' => ['nullable', 'string'],
            'company.entity.director' => ['nullable', 'array'],
            'company.entity.director.position' => ['nullable', 'string'],
            'company.entity.director.powerDocument' => ['nullable', 'string'],
            'company.entity.director.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'company.entity.director.person' => ['nullable', 'array'],
            'company.entity.director.person.firstName' => ['nullable', 'string'],
            'company.entity.director.person.lastName' => ['nullable', 'string'],
            'company.entity.director.person.middleName' => ['nullable', 'string'],
            'company.entity.director.company' => ['nullable', 'array'],
            'company.entity.director.company.fullName' => ['nullable', 'string'],
            'company.entity.director.company.inn' => ['nullable', 'string'],
            'company.entity.contacts' => ['nullable', 'array'],
            'company.entity.contacts.*.id' => ['nullable', 'string'],
            'company.entity.contacts.*.fio' => ['nullable', 'string'],
            'company.entity.contacts.*.phone' => ['nullable', 'string'],
            'company.entity.contacts.*.email' => ['nullable', 'string'],
            'company.entity.founders' => ['nullable', 'array'],
            'company.entity.founders.*.share' => ['nullable', 'numeric'],
            'company.entity.founders.*.removable' => ['nullable', 'boolean'],
            'company.entity.founders.*.type' => ['nullable', 'string', Rule::in(FounderTypeEnum::plain())],
            'company.entity.founders.*.person' => ['nullable', 'array'],
            'company.entity.founders.*.person.lastName' => ['nullable', 'string'],
            'company.entity.founders.*.person.firstName' => ['nullable', 'string'],
            'company.entity.founders.*.person.middleName' => ['nullable', 'string'],
            'company.entity.founders.*.person.inn' => ['nullable', 'string'],
            'company.entity.founders.*.person.documentSeries' => ['nullable', 'string'],
            'company.entity.founders.*.person.documentNumber' => ['nullable', 'string'],
            'company.entity.founders.*.person.documentCode' => ['nullable', 'string'],
            'company.entity.founders.*.person.documentIssued' => ['nullable', 'string'],
            'company.entity.founders.*.person.documentDate' => ['nullable', 'string'],
            'company.entity.founders.*.person.birthDate' => ['nullable', 'string'],
            'company.entity.founders.*.company' => ['nullable', 'array'],
            'company.entity.founders.*.company.fullName' => ['nullable', 'string'],
            'company.entity.founders.*.company.inn' => ['nullable', 'string'],
            'company.entity.founders.*.company.country' => ['nullable', 'string'],
            'company.entity.founders.*.company.oksm' => ['nullable', 'string'],
            'company.entity.founders.*.company.registrationCode' => ['nullable', 'string'],
            'company.entity.founders.*.company.registrationAgency' => ['nullable', 'string'],
            'company.entity.founders.*.company.address' => ['nullable', 'string'],
            'agents' => ['nullable', 'array'],
            'agents.*.id' => ['nullable', 'string'],
            'agents.*.agent_id' => ['nullable', 'string'],
            'agents.*.entity_id' => ['nullable', 'string'],
            'agents.*.commission' => ['nullable', 'numeric'],
            'agents.*.payment_status' => ['nullable', 'string', Rule::in(DealAgentPaymentStatus::plain())],
            'agents.*.removable' => ['nullable', 'boolean'],
            'agents.*.contacts' => ['nullable', 'array'],
            'agents.*.contacts.*.id' => ['nullable', 'string'],
            'agents.*.contacts.*.fio' => ['nullable', 'string'],
            'agents.*.contacts.*.email' => ['nullable', 'string'],
            'agents.*.contacts.*.phone' => ['nullable', 'string'],
            'agents.*.contacts.*.removable' => ['nullable', 'boolean'],
            'organizationId' => ['nullable', 'string'],
        ];
    }

    public function toSaveDealDto(): SaveDealDto
    {
        $data = $this->all();

        unset($data['company']);
        unset($data['commission']);
        unset($data['contacts']);
        unset($data['customer']);
        unset($data['beneficiary']);
        $dto = (new Hydrator())->create(SaveDealDto::class, $data);
        $dto->commission = $this->toCommissionDto();
        $dto->company = $this->toCompanyDto();
        $dto->customer = $this->toCustomer();
        $dto->beneficiary = $this->toBeneficiary();
        $dto->contacts = $this->toDealContactDtoCollection(!empty($dto->company));

        $currentUser = new CurrentUser();
        $currentUser->id = $this->user()->id;
        $dto->currentUser = $currentUser;
        if (!$this->user()->hasPermissionTo('deal.write.paid_for')) {
            $dto->paidFor = $this->deal->paid_for ?? null;
        }
        if ($this->deal && $this->deal->isClosedByMonth($this->user())) {
            $dto->responsibleUser->id = $this->deal->responsible_user_id;
            $dto->manager->id = $this->deal->manager_user_id;
            $dto->department->id = $this->deal->department_id;
            $dto->clientType = $this->deal->client_type ? $this->deal->client_type->value : null;
            $dto->issuedChannel = $this->deal->issued_channel ? $this->deal->issued_channel->value : null;
            $dto->issuedBank = $this->deal->issued_bank ?? null;
            $dto->profileType = $this->deal->profile_type;
            $dto->hasBeenInAnalytics = $this->deal->has_been_in_analytics;
            $dto->refusalReason = $this->deal->refusal_reason;
            $dto->agents = $this->deal->dealAgents->toArray();
        }
        /** @var User $responsibleUser */
        $responsibleUser = User::find($dto->responsibleUser->id);
        $dto->department->id = $responsibleUser ? $responsibleUser->department_id : $dto->department->id;
        return $dto;
    }

    private function toDealContactDtoCollection(bool $isRemovable = false): Collection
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
            $dto->removable = $isRemovable ?: ($contact['removable'] ?? false);
            $dto->ownerId = $owner->id;
            $contacts->push($dto);
        }
        return $contacts;
    }

    private function toCompanyDto(): CompanyDto|null
    {
        if (empty($this->company['entity']['inn'] ?? null)) {
            return null;
        }
        $dto = new CompanyDto();
        $dto->inn = $this->company['entity']['inn'];
        $dto->ogrn = $this->company['entity']['ogrn'] ?? null;
        $dto->responsible_user_id = $this->responsibleUser['id'] ?? null;
        $dto->user_id = Auth::user()->id;
        $dto->source_type = DealSourceType::tryFrom($this->sourceType);
        $dto->source_channel = DealSourceChannel::tryFrom($this->sourceChannel);
        $dto->source_agent_id = $this->agents[0]['agent_id'] ?? null;
        $dto->entity = $this->toEntityDto();
        return $dto;
    }

    private function toEntityDto(): EntityDto
    {
        $dto = new EntityDto();
        $dto->inn = $this->company['entity']['inn'] ?? null;
        $dto->kpp = $this->company['entity']['kpp'] ?? null;
        $dto->ogrn = $this->company['entity']['ogrn'] ?? null;
        $dto->shortName = $this->company['entity']['fullName'] ?? null;
        $dto->fullName = $this->company['entity']['fullName'] ?? null;
        $dto->address = $this->company['entity']['address'] ?? null;
        $dto->addressData = $this->toAddressDto();
        $dto->registrationDate = $this->company['entity']['registrationDate'] ?? null;
        $dto->contactEmail = $this->company['entity']['contactEmail'] ?? null;
        $dto->contactPhone = Helper::preparePhone($this->company['entity']['contactPhone'] ?? null);
        $dto->bankBik = $this->company['entity']['bankBik'] ?? null;
        $dto->bankName = $this->company['entity']['bankName'] ?? null;
        $dto->bankCorrespondentAccount = $this->company['entity']['bankCorrespondentAccount'] ?? null;
        $dto->bankAccountNumber = $this->company['entity']['bankAccountNumber'] ?? null;
        $dto->director = $this->company['entity']['director']
            ? (new Hydrator())->create(EntityDirectorDto::class, $this->company['entity']['director'])
            : null;
        $dto->founders = collect($this->company['entity']['founders'] ?? [])->map(function ($founder) {
            return (new Hydrator())->create(EntityFounderDto::class, $founder);
        });
        $dto->contacts = $this->toEntityContactDtoCollection();
        return $dto;
    }

    public function toAddressDto(): AddressDto
    {
        $dto = new AddressDto();
        $dto->id = $this->company['entity']['addressData']['id'] ?? null;
        $dto->region = $this->company['entity']['addressData']['region'] ?? null;
        $dto->district = $this->company['entity']['addressData']['district'] ?? null;
        $dto->postcode = $this->company['entity']['addressData']['postcode'] ?? null;
        $dto->city = $this->company['entity']['addressData']['city'] ?? null;
        $dto->street = $this->company['entity']['addressData']['street'] ?? null;
        $dto->building = $this->company['entity']['addressData']['building'] ?? null;
        $dto->frame = $this->company['entity']['addressData']['frame'] ?? null;
        $dto->room = $this->company['entity']['addressData']['room'] ?? null;

        if (!$dto->isEmpty()) {
            return $dto;
        }
        return AddressHelper::parse($this->company['entity']['address']);
    }

    private function toEntityContactDtoCollection(): Collection
    {
        /** @var User $user */
        $owner = Auth::user();
        $contacts = new Collection();
        foreach ($this->company['entity']['contacts'] ?? [] as $contact) {
            $dto = new ContactDto();
            $dto->id = $contact['id'] ?? null;
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->removable = $contact['removable'] ?? false;
            $dto->ownerId = $owner->id;
            $contacts->push($dto);
        }
        foreach ($this->contacts ?? [] as $contact) {
            $dto = new ContactDto();
            $dto->fio = $contact['fio'] ?? null;
            $dto->phone = $contact['phone'] ?? null;
            $dto->email = $contact['email'] ?? null;
            $dto->removable = $contact['removable'] ?? false;
            $dto->ownerId = $owner->id;
            $contacts->push($dto);
        }
        return $contacts;
    }

    private function toCustomer(): ?EntityDto
    {
        if (empty($this->customer)) {
            return null;
        }
        $dto = new EntityDto();
        $dto->id = $this->customer['id'] ?? null;
        $dto->fullName = $this->customer['fullName'] ?? null;
        $dto->inn = $this->customer['inn'] ?? null;
        $dto->kpp = $this->customer['kpp'] ?? null;
        $dto->ogrn = $this->customer['ogrn'] ?? null;
        $dto->address = $this->customer['address'] ?? null;
        $dto->addressData = $this->toCustomerAddressDto();
        $dto->contactEmail = $this->customer['contactEmail'] ?? null;
        $dto->contactPhone = $this->customer['contactPhone'] ?? null;
        $dto->bankBik = $this->customer['bankBik'] ?? null;
        $dto->bankName = $this->customer['bankName'] ?? null;
        $dto->bankAccountNumber = $this->customer['bankAccountNumber'] ?? null;
        $dto->bankCorrespondentAccount = $this->customer['bankCorrespondentAccount'] ?? null;
        $dto->director = $this->customer['director']
            ? (new Hydrator())->create(EntityDirectorDto::class, $this->customer['director'])
            : null;
        return $dto;
    }

    public function toCustomerAddressDto(): AddressDto
    {
        $dto = new AddressDto();
        $dto->id = $this->customer['addressData']['id'] ?? null;
        $dto->region = $this->customer['addressData']['region'] ?? null;
        $dto->district = $this->customer['addressData']['district'] ?? null;
        $dto->postcode = $this->customer['addressData']['postcode'] ?? null;
        $dto->city = $this->customer['addressData']['city'] ?? null;
        $dto->street = $this->customer['addressData']['street'] ?? null;
        $dto->building = $this->customer['addressData']['building'] ?? null;
        $dto->frame = $this->customer['addressData']['frame'] ?? null;
        $dto->room = $this->customer['addressData']['room'] ?? null;

        if (!$dto->isEmpty()) {
            return $dto;
        }
        return AddressHelper::parse($this->customer['address']);
    }

    private function toBeneficiary(): ?EntityDto
    {
        if (empty($this->beneficiary)) {
            return null;
        }
        $dto = new EntityDto();
        $dto->id = $this->beneficiary['id'] ?? null;
        $dto->fullName = $this->beneficiary['fullName'] ?? null;
        $dto->inn = $this->beneficiary['inn'] ?? null;
        $dto->kpp = $this->beneficiary['kpp'] ?? null;
        $dto->ogrn = $this->beneficiary['ogrn'] ?? null;
        return $dto;
    }

    private function toCommissionDto(): CommissionDto
    {
        $dto = new CommissionDto();
        $dto->rate = $this->commission['rate'];
        $dto->commission = $this->commission['commission'];
        if ($this->user()->hasPermissionTo('deal.write.commission.budget')) {
            $dto->budget = $this->commission['budget'];
            $dto->budgetPaidFor = $this->commission['budgetPaidFor'] ? Carbon::parse($this->commission['budgetPaidFor']) : null;
        } else {
            $dto->budget = $this->deal->commission->budget ?? null;
            $dto->budgetPaidFor = $this->deal->commission->budget_paid_for ?? null;
        }
        if ($this->deal && $this->deal->isClosedByMonth($this->user())) {
            $dto->rate = $this->deal->commission->rate ?? null;
            $dto->commission = $this->deal->commission->commission ?? null;
            $dto->budget = $this->deal->commission->budget ?? null;
            $dto->budgetPaidFor = $this->deal->commission->budget_paid_for ?? null;
        }
        return $dto;
    }
}
