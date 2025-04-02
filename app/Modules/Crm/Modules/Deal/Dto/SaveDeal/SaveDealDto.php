<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityFounderDto;
use App\Models\Base\Traits\ArrayableDTO;
use App\Modules\Crm\Modules\Company\Dto\SaveBeneficiaryDto;
use App\Modules\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Modules\Crm\Modules\Company\Dto\SaveCustomerDto;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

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
    public bool $hasBeenInAnalytics = false;
    public array $agents;
    public string|null $organizationId = null;
    public ?string $warrantyEndDate = null;
    public ?string $purchaseNumber = null;
    public ?string $purchaseLink = null;
    public ?string $purchaseContractNumber = null;
    public ?string $procurementObject = null;
    public ?string $customerType = null;
    public Board $board;
    public Company $company;
    public DealUser $responsibleUser;
    public CurrentUser $currentUser;
    public ?DealUser $manager = null;
    public ?Department $department = null;
    public CommissionDto $commission;
    public Entity $customer;
    public Entity $beneficiary;

    public function toSaveCompanyDto(): SaveCompanyDto|null
    {
        if (empty($this->company->entity->inn ?? null)) {
            return null;
        }
        $dto = new SaveCompanyDto();

        $dto->inn = $this->company->entity->inn;
        $dto->ogrn = $this->company->entity->ogrn;
        $dto->fullName = $this->company->entity->fullName;
        $dto->sourceType = $this->sourceType;
        $dto->sourceChannel = $this->sourceChannel;
        $dto->sourceAgentId = $this->agents[0]['agent_id'] ?? null;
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
        $dto->director = new EntityDirectorDto();
        $dto->director->firstName = $this->company->entity->director->firstName;
        $dto->director->lastName = $this->company->entity->director->lastName;
        $dto->director->middleName = $this->company->entity->director->middleName;
        $dto->director->position = $this->company->entity->director->position;
        $dto->director->powerDocument = $this->company->entity->director->powerDocument;
        $dto->founders = new Collection();
        foreach ($this->company->entity->founders as $founder) {
            $founderDto = new EntityFounderDto();
            $founderDto->firstName = $founder['firstName'];
            $founderDto->lastName = $founder['lastName'];
            $founderDto->middleName = $founder['middleName'];
            $founderDto->inn = $founder['inn'];
            $founderDto->documentSeries = $founder['documentSeries'];
            $founderDto->documentNumber = $founder['documentNumber'];
            $founderDto->documentCode = $founder['documentCode'];
            $founderDto->documentIssued = $founder['documentIssued'];
            $founderDto->documentDate = $founder['documentDate'];
            $founderDto->share = $founder['share'];
            $founderDto->removable = $founder['removable'] ?? false;
            $dto->founders->push($founderDto);
        }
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
