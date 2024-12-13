<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\Attributes\WritingStyle;
use Illuminate\Contracts\Support\Arrayable;

class SaveDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $exec_sum = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $credit_sum = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $budget_company = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $budget_agent = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $client_type = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $product_type = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $source_type = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $source_channel = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $issued_channel = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $issued_bank = null;
    #TODO: enum
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $issued_portal = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $profile_type = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $refusal_reason = null;
    public ?float $rate = null;
    public ?float $commission = null;
    public ?float $income = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $company_income = null;
    public string $state;
    public Board $board;
    public Company $company;
    public DealUser $responsibleUser;
    public CurrentUser $currentUser;
    public ?DealUser $manager = null;
    public ?Department $department = null;
    public bool $hasBeenInAnalytics = false;

    public function toSaveCompanyDto(): SaveCompanyDto
    {
        $dto = new SaveCompanyDto();

        $dto->inn = $this->company->entity->inn;
        $dto->ogrn = $this->company->entity->ogrn;
        $dto->full_name = $this->company->entity->full_name;
        $dto->contact_phone = $this->company->entity->contact_phone;
        $dto->contact_email = $this->company->entity->contact_email;
        $dto->contact_site = $this->company->entity->contact_site;
        $dto->contacts = $this->company->entity->contacts;
        $dto->currentUserId = $this->currentUser->id;
        $dto->responsibleUserId = $this->responsibleUser->id;

        return $dto;
    }
}
