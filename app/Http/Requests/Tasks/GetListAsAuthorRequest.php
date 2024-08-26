<?php

namespace App\Http\Requests\Tasks;

use App\Http\Dto\Tasks\Request\List\CriteriaDto;

class GetListAsAuthorRequest extends GetTaskListRequest
{
    public function transform(): CriteriaDto
    {
        /** @var CriteriaDto $dto */
        $dto = parent::transform();

        $dto->authorId = $this->user()->id;

        return $dto;
    }
}
