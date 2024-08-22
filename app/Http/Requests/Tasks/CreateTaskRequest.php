<?php

namespace App\Http\Requests\Tasks;

use App\Core\Http\Requests\TransformableRequest;
use App\Http\Dto\Tasks\Request\Create\CreateTaskDto;

class CreateTaskRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'message' => ['required', 'string'],
            'responsibleId' => ['required', 'string', 'exists:users,id'],
            'plannedDate' => ['required', 'date'],
            'typeId' => ['required', 'string', 'exists:task_types,id'],
        ];
    }

    public function getTransformerClass(): string
    {
        return CreateTaskDto::class;
    }

    public function transform(): CreateTaskDto
    {
        /** @var CreateTaskDto $dto */
        $dto = parent::transform();

        $dto->authorId = $this->user()->id;

        return $dto;
    }
}
