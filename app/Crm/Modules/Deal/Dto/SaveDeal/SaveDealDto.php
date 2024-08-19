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

    public function toSaveCompanyDto(): SaveCompanyDto
    {
        $dto = new SaveCompanyDto();

        $dto->inn = $this->company->entity->inn;
        $dto->ogrn = $this->company->entity->ogrn;
        # TODO: consistency with case
        $dto->fullName = $this->company->entity->full_name;
        $dto->currentUserId = $this->currentUser->id;

        return $dto;
    }
}
