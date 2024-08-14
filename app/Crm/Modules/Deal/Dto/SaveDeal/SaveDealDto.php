<?php

namespace App\Crm\Modules\Deal\Dto\SaveDeal;

use App\Crm\Modules\Company\Dto\SaveCompanyDto;
use App\Models\Base\Traits\ArrayableDTO;
use Illuminate\Contracts\Support\Arrayable;

class SaveDealDto implements Arrayable
{
    use ArrayableDTO;

    public string $title;
    public float $sum;
    public string $state;
    public Board $board;
    public Company $company;
    public ResponsibleUser $responsibleUser;
    public CurrentUser $currentUser;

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
