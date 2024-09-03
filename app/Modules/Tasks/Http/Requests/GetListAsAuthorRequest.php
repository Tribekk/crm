<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Modules\Tasks\Dto\Request\List\CriteriaDto;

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
