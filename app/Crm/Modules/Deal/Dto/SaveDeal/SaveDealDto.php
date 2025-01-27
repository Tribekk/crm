<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Crm\Modules\Company\Dto\SaveDirectorDto;
use App\Models\Base\Traits\ArrayableDTO;
use ClassTransformer\Attributes\WritingStyle;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;

class SaveDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $exec_sum = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?float $credit_sum = null;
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
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $profile_type = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $refusal_reason = null;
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
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $warranty_end_date = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $purchase_number = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $procurement_object = null;
    #[WritingStyle(WritingStyle::STYLE_CAMEL_CASE, WritingStyle::STYLE_SNAKE_CASE)]
    public ?string $beneficiary_inn = null;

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
        $dto->bank_bik = $this->company->entity->bank_bik;
        $dto->bank_account_number = $this->company->entity->bank_account_number;
        $dto->bank_name = $this->company->entity->bank_name;
        $dto->bank_correspondent_account = $this->company->entity->bank_correspondent_account;
        $dto->director = new SaveDirectorDto();
        $dto->director->first_name = $this->company->entity->director->first_name;
        $dto->director->last_name = $this->company->entity->director->last_name;
        $dto->director->middle_name = $this->company->entity->director->middle_name;
        $dto->director->position = $this->company->entity->director->position;
        $dto->director->power_document = $this->company->entity->director->power_document;

        return $dto;
    }
}
