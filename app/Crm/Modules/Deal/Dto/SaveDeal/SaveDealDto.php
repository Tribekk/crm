<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Crm\Modules\Company\Dto\SaveCustomerDto;
use App\Crm\Modules\Company\Dto\SaveDirectorDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    public ?float $preliminaryBudget = null;
    public ?string $plannedDate = null;
    public ?float $execSum = null;
    public ?float $creditSum = null;
    public ?string $clientType = null;
    public ?string $productType = null;
    public ?string $productPurpose = null;
    public ?string $sourceType = null;
    public ?string $sourceChannel = null;
    public ?string $issuedChannel = null;
    public ?string $profileType = null;
    public ?string $refusalReason = null;
    public string $state;
    public Board $board;
    public Company $company;
    public DealUser $responsibleUser;
    public CurrentUser $currentUser;
    public ?DealUser $manager = null;
    public ?Department $department = null;
    public bool $hasBeenInAnalytics = false;
    public array $agents;
    public CommissionDto $commission;
    public string|null $organizationId = null;
    public ?string $warrantyEndDate = null;
    public ?string $purchaseNumber = null;
    public ?string $procurementObject = null;
    public ?string $beneficiaryInn = null;
    public ?string $customerType = null;
    public Entity $customer;

    public function toSaveCompanyDto(): SaveCompanyDto|null
    {
        if (empty($this->company->entity->inn ?? null)) {
            return null;
        }
        $dto = new SaveCompanyDto();

        $dto->inn = $this->company->entity->inn;
        $dto->ogrn = $this->company->entity->ogrn;
        $dto->fullName = $this->company->entity->fullName;
        $dto->contactPhone = $this->company->entity->contactPhone;
        $dto->contactEmail = $this->company->entity->contactEmail;
        $dto->contactSite = $this->company->entity->contactSite;
        $dto->contacts = $this->company->entity->contacts;
        $dto->currentUserId = $this->currentUser->id;
        $dto->responsibleUserId = $this->responsibleUser->id;
        $dto->bankBik = $this->company->entity->bankBik;
        $dto->bankAccountNumber = $this->company->entity->bankAccountNumber;
        $dto->bankName = $this->company->entity->bankName;
        $dto->bankCorrespondentAccount = $this->company->entity->bankCorrespondentAccount;
        $dto->director = new SaveDirectorDto();
        $dto->director->firstName = $this->company->entity->director->firstName;
        $dto->director->lastName = $this->company->entity->director->lastName;
        $dto->director->middleName = $this->company->entity->director->middleName;
        $dto->director->position = $this->company->entity->director->position;
        $dto->director->powerDocument = $this->company->entity->director->powerDocument;

        return $dto;
    }

    public function toSaveCustomerDto(): SaveCustomerDto|null
    {
        if (empty($this->customer)) {
            return null;
        }
        $dto = new SaveCustomerDto();
        $dto->entityId = $this->customer->id;
        $dto->fullName = $this->customer->fullName;
        $dto->inn = $this->customer->inn;
        $dto->kpp = $this->customer->kpp;
        $dto->ogrn = $this->customer->ogrn;
        $dto->contactEmail = $this->customer->contactEmail;
        $dto->contactPhone = $this->customer->contactPhone;
        $dto->bankBik = $this->customer->bankBik;
        $dto->bankName = $this->customer->bankName;
        $dto->bankAccountNumber = $this->customer->bankAccountNumber;
        $dto->bankCorrespondentAccount = $this->customer->bankCorrespondentAccount;
        $dto->director = new SaveDirectorDto();
        $dto->director->firstName = $this->customer->director->firstName;
        $dto->director->lastName = $this->customer->director->lastName;
        $dto->director->middleName = $this->customer->director->middleName;
        $dto->director->position = $this->customer->director->position;
        $dto->director->powerDocument = $this->customer->director->powerDocument;
        return $dto;
    }
}
