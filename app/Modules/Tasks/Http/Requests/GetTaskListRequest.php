<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\List\CriteriaDto;

class GetTaskListRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.status' => ['nullable', 'string'],
            'filter.closed24' => ['nullable', 'boolean'],
            'filter.createdAt.from' => ['nullable', 'date'],
            'filter.createdAt.to' => ['nullable', 'date'],
            'filter.startDate.from' => ['nullable', 'date'],
            'filter.startDate.to' => ['nullable', 'date'],
            'filter.plannedDate.from' => ['nullable', 'date'],
            'filter.plannedDate.to' => ['nullable', 'date'],
            'filter.finishDate.from' => ['nullable', 'date'],
            'filter.finishDate.to' => ['nullable', 'date'],
            'filter.responsible' => ['nullable', 'array'],
            'filter.author' => ['nullable', 'array'],
            'filter.text' => ['nullable', 'string'],
            'filter.type' => ['nullable', 'string'],
            'filter.viewed' => ['nullable', 'boolean'],
            'sort.direction' => ['nullable', 'string'],
            'sort.column' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'filter' => array_merge($this->filter ?? [], [
                'closed24' => ($this->filter['closed24'] ?? null) === 'true'
            ])
        ]);
    }

    public function getTransformerClass(): string
    {
        return CriteriaDto::class;
    }
}
