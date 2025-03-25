<?php

namespace App\Http\Requests\Agent;

use App\Core\Http\Requests\TransformableRequest;
use App\Http\Dto\Agent\CriteriaDto;
use App\Models\User;

class AgentListRequest extends TransformableRequest
{
    public function getTransformerClass(): string
    {
        return CriteriaDto::class;
    }

    public function rules(): array
    {
        return [
            'filter' => ['nullable', 'array'],
            'filter.search' => ['nullable', 'string'],
            'sort.direction' => ['nullable', 'string'],
            'sort.column' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'limit' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected function prepareForValidation(): void
    {
        /** @var User $user */
        $user = $this->user();
        $this->merge([
            'userId' => $user->id,
            'paginate' => !empty($this->limit) ? ['limit' => $this->limit, 'page' => $this->page ?? 1 ] : null
        ]);
    }
}
