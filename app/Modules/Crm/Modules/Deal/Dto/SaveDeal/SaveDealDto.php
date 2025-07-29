<?php

namespace App\Modules\Crm\Modules\Deal\Dto\SaveDeal;

use App\Http\Dto\Contact\ContactDto;
use App\Http\Dto\Entity\EntityDirectorDto;
use App\Http\Dto\Entity\EntityDto;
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
    public ?bool $isReturned = null;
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
    public EntityDto|null $customer = null;
    public EntityDto|null $beneficiary = null;
    public CompanyDto|null $company = null;
    public string|null $accountingComment = null;
    public string|null $accountingPackage = null;

    /** @var Collection<ContactDto> */
    public Collection $contacts;
    public bool $isFrameworkAgreement = false;
    public string|null $frameworkAgreementNumber = null;
    public string|null $frameworkAgreementDate = null;
}
