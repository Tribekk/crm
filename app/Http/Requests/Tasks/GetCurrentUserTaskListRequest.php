<?php

namespace App\Http\Requests\Tasks;

use App\Http\Dto\Tasks\Request\List\CriteriaDto;

class GetCurrentUserTaskListRequest extends GetTaskListRequest
{
    public function transform(): CriteriaDto
    {
        /** @var CriteriaDto $dto */
        $dto = parent::transform();

        $dto->userId = $this->user()->id;

        return $dto;
    }
}
