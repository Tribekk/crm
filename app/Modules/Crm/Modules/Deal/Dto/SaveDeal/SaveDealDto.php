<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Modules\Company\Dto\SaveBeneficiaryDto;
use App\Modules\Crm\Modules\Company\Dto\SaveCustomerDto;
use App\Modules\Crm\Modules\Company\Repository\Dto\CompanyDto;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class SaveDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    public ?float $preliminaryBudget = null;
    public ?string $plannedDate = null;
    public ?string $paidFor = null;
    public ?float $execSum = null;
    public ?float $creditSum = null;
    public ?string $clientType = null;
    public ?string $productType = null;
    public ?string $productPurpose = null;
    public ?string $sourceType = null;
    public ?string $sourceChannel = null;
    public ?bool $notTargeted = null;
    public ?string $issuedChannel = null;
    public ?string $issuedBank = null;
    public ?string $profileType = null;
    public ?string $refusalReason = null;
    public bool $hasBeenInAnalytics = false;
    public array $agents = [];
    public string|null $organizationId = null;
    public ?string $warrantyEndDate = null;
    public ?string $purchaseNumber = null;
    public ?string $purchaseLink = null;
    public ?string $purchaseContractNumber = null;
    public ?string $procurementObject = null;
    public ?string $customerType = null;
    public Board $board;
    public State $state;
    public DealUser $responsibleUser;
    public CurrentUser $currentUser;
    public ?DealUser $manager = null;
    public ?Department $department = null;
    public CommissionDto|null $commission = null;
    public Entity $customer;
    public Entity $beneficiary;
    public CompanyDto|null $company = null;
    public string|null $accountingComment = null;
    public string|null $accountingPackage = null;

    /** @var Collection<ContactDto> */
    public Collection $contacts;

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
        $dto->director = new EntityDirectorDto();
        $dto->director->firstName = $this->customer->director->firstName;
        $dto->director->lastName = $this->customer->director->lastName;
        $dto->director->middleName = $this->customer->director->middleName;
        $dto->director->position = $this->customer->director->position;
        $dto->director->powerDocument = $this->customer->director->powerDocument;
        return $dto;
    }

    public function toSaveBeneficiaryDto(): SaveBeneficiaryDto|null
    {
        if (empty($this->beneficiary)) {
            return null;
        }
        $dto = new SaveBeneficiaryDto();
        $dto->entityId = $this->beneficiary->id ?? null;
        $dto->fullName = $this->beneficiary->fullName ?? null;
        $dto->inn = $this->beneficiary->inn ?? null;
        $dto->kpp = $this->beneficiary->kpp ?? null;
        $dto->ogrn = $this->beneficiary->ogrn ?? null;
        return $dto;
    }
}
