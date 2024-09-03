<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Modules\Tasks\Dto\Request\List\CriteriaDto;

class GetListAsResponsibleRequest extends GetTaskListRequest
{
    public function transform(): CriteriaDto
    {
        /** @var CriteriaDto $dto */
        $dto = parent::transform();

        $dto->responsibleId = $this->user()->id;

        return $dto;
    }
}
