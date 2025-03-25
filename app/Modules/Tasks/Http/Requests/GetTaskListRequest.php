<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Models\User;
use App\Modules\Tasks\Dto\Request\List\CriteriaDto;

class GetTaskListRequest extends TransformableRequest
{
    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.search' => ['nullable', 'string'],
            'filter.statuses' => ['nullable', 'array'],
            'filter.closed24' => ['nullable', 'boolean'],
            'filter.hasEstimate' => ['nullable', 'boolean'],
            'filter.hasPlannedFinishDate' => ['nullable', 'boolean'],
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
            'filter.iAmAuthor' => ['nullable', 'boolean'],
            'filter.iAmResponsible' => ['nullable', 'boolean'],
            'filter.isActive' => ['nullable', 'boolean'],
            'filter.isCheck' => ['nullable', 'boolean'],
            'filter.isClosed' => ['nullable', 'boolean'],
            'filter.hasError' => ['nullable', 'boolean'],
            'sort.direction' => ['nullable', 'string'],
            'sort.column' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
            'status' => 'nullable|string',
            'cursor' => 'nullable|string',
        ];
    }

    public function getTransformerClass(): string
    {
        return CriteriaDto::class;
    }

    protected function prepareForValidation(): void
    {
        /** @var User $user */
        $user = $this->user();
        $responsibleId = ($this->filter['iAmResponsible'] ?? null) === 'true' ? $user->id : null;
        if ($user->hasAnyPermission(['task.accessOnlyMy'])) {
            $responsibleId = $user->id;
        }
        $authorId = ($this->filter['iAmAuthor'] ?? null) === 'true' ? $this->user()->id : null;
        $this->merge([
            'filter' => array_merge($this->filter ?? [], [
                'closed24' => ($this->filter['closed24'] ?? null) === 'true',
                'hasEstimate' => ($this->filter['hasEstimate'] ?? null) === 'true',
                'hasPlannedFinishDate' => ($this->filter['hasPlannedFinishDate'] ?? null) === 'true',
                'iAmAuthor' => ($this->filter['iAmAuthor'] ?? null) === 'true',
                'iAmResponsible' => ($this->filter['iAmResponsible'] ?? null) === 'true',
                'isActive' => ($this->filter['isActive'] ?? null) === 'true',
                'isCheck' => ($this->filter['isCheck'] ?? null) === 'true',
                'isClosed' => ($this->filter['isClosed'] ?? null) === 'true',
                'hasError' => ($this->filter['hasError'] ?? null) === 'true',
                'responsibleId' => $responsibleId,
                'authorId' => $authorId,
            ]),
            'status' => $this->get('status'),
            'userId' => $user->id
        ]);
    }
}
