<?php

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal\External;

use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\User;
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
            'type' => ['required', 'string'],
            'phone' => ['required', 'string'],
            'productType' => ['required_if:type:bg', 'string'],
            'productPurpose' => ['required_if:type:bg', 'string'],
            'sum' => ['required_if:type:bg', 'string'],
            'legalForm' => ['required_if:type:credit', 'string'],
            'inn' => ['required_if:type:credit', 'string', 'regex:/^([\d]{10})$|^([\d]{12})$/i'],
            'period' => ['required_if:type:credit', 'string'],
            'revenue' => ['required_if:type:credit', 'string'],
            'email' => ['nullable', 'string'],
        ];
    }

    public function toSaveDealDto(): SaveDealDto
    {
        $data = $this->all();
        unset($data['company']);
        unset($data['commission']);
        $dto = (new Hydrator())->create(SaveDealDto::class, $data);
        $dto->commission = $this->toCommissionDto();
        $dto->company = $this->toCompanyDto();
        $currentUser = new CurrentUser();
        $currentUser->id = $this->user()->id;
        $dto->currentUser = $currentUser;
        if (!$this->user()->hasPermissionTo('deal.write.paid_for')) {
            $dto->paidFor = $this->deal->paid_for ?? null;
        }
        return $dto;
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
        $dto->registrationDate = $this->company['entity']['registrationDate'] ?? null;
        $dto->contactEmail = $this->company['entity']['contactEmail'] ?? null;
        $dto->contactPhone = $this->company['entity']['contactPhone'] ?? null;
        $dto->contactSite = $this->company['entity']['contactSite'] ?? null;
        $dto->bankBik = $this->company['entity']['bank_bik'] ?? null;
        $dto->bankName = $this->company['entity']['bank_name'] ?? null;
        $dto->bankCorrespondentAccount = $this->company['entity']['bank_correspondent_account'] ?? null;
        $dto->bankAccountNumber = $this->company['entity']['bank_account_number'] ?? null;
        $dto->director = $this->toEntityDirectorDto();
        $dto->founders = $this->toFounderDtoCollection();
        $dto->contacts = $this->toContactDtoCollection();
        return $dto;
    }

    private function toEntityDirectorDto(): EntityDirectorDto
    {
        $director = new EntityDirectorDto();
        $director->firstName = $this->company['entity']['director']['firstName'];
        $director->lastName = $this->company['entity']['director']['lastName'];
        $director->middleName = $this->company['entity']['director']['middleName'];
        $director->position = $this->company['entity']['director']['position'];
        $director->powerDocument = $this->company['entity']['director']['powerDocument'];
        return $director;
    }

    private function toFounderDtoCollection(): Collection
    {
        $founders = new Collection();
        foreach (($this->company['entity']['founders'] ?? []) as $founder) {
            $founderDto = new EntityFounderDto();
            $founderDto->lastName = $founder['lastName'];
            $founderDto->firstName = $founder['firstName'];
            $founderDto->middleName = $founder['middleName'];
            $founderDto->inn = $founder['inn'];
            $founderDto->documentSeries = $founder['documentSeries'];
            $founderDto->documentNumber = $founder['documentNumber'];
            $founderDto->documentCode = $founder['documentCode'];
            $founderDto->documentIssued = $founder['documentIssued'];
            $founderDto->documentDate = $founder['documentDate'];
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
        foreach (($this->company['entity']['contacts'] ?? []) as $contact) {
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

    private function toCommissionDto(): CommissionDto
    {
        $dto = new CommissionDto();
        $dto->rate = $this->commission['rate'];
        $dto->commission = $this->commission['commission'];
        $dto->commissionPaymentStatus = $this->commission['commissionPaymentStatus'];
        if ($this->user()->hasPermissionTo('deal.write.commission.budget')) {
            $dto->budget = $this->commission['budget'];
            $dto->commissionPaymentStatus = $this->commission['commissionPaymentStatus'];
            $dto->budgetPaidFor = $this->commission['budgetPaidFor'] ? Carbon::parse($this->commission['budgetPaidFor']) : null;
        } else {
            $dto->budget = $this->deal->commission->budget ?? null;
            $dto->commissionPaymentStatus = $this->deal->commission->commissionPaymentStatus ?? null;
            $dto->budgetPaidFor = $this->deal->commission->budget_paid_for ?? null;
        }
        return $dto;
    }
}
