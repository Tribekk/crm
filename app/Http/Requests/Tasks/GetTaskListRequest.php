<?php

namespace App\Http\Requests\Tasks;

use App\Core\Http\Requests\TransformableRequest;
use App\Http\Dto\Tasks\Request\List\CriteriaDto;

class GetTaskListRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.status' => ['nullable', 'string'],
            'filter.createdAt.from' => ['nullable', 'date'],
            'filter.createdAt.to' => ['nullable', 'date'],
            'filter.startDate.from' => ['nullable', 'date'],
            'filter.startDate.to' => ['nullable', 'date'],
            'filter.plannedDate.from' => ['nullable', 'date'],
            'filter.plannedDate.to' => ['nullable', 'date'],
            'filter.finishDate.from' => ['nullable', 'date'],
            'filter.finishDate.to' => ['nullable', 'date'],
            'filter.responsibleFio' => ['nullable', 'string'],
            'filter.authorFio' => ['nullable', 'string'],
            'filter.text' => ['nullable', 'string'],
            'filter.type' => ['nullable', 'string'],
            'filter.viewed' => ['nullable', 'boolean'],
            'sort.direction' => ['nullable', 'string'],
            'sort.column' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function getTransformerClass(): string
    {
        return CriteriaDto::class;
    }
}
