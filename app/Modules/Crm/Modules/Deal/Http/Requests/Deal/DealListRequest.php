<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Deal\Http\Requests\Deal;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DealListRequest
 *
 * @property-read int        $page
 * @property-read int        $limit
 * @property-read array|null $filter
 */
class DealListRequest extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'page' => 'sometimes|numeric',
            'limit' => 'sometimes|numeric',
            'filter' => 'sometimes|array',
            'filter.board' => 'nullable|string',
            'filter.search' => 'nullable|string',
            'filter.createdAt' => 'sometimes|array',
            'filter.createdAt.from' => 'nullable|string',
            'filter.createdAt.to' => 'nullable|string',
            'filter.states' => 'sometimes|array',
            'filter.states_not' => 'sometimes|array',
            'filter.managers' => 'sometimes|array',
            'filter.departments' => 'sometimes|array',
            'filter.paid_for' => 'sometimes|array',
            'filter.paid_for.from' => 'nullable|string',
            'filter.paid_for.to' => 'nullable|string',
            'filter.task_closed_at' => 'sometimes|array',
            'filter.task_closed_at.from' => 'nullable|string',
            'filter.task_closed_at.to' => 'nullable|string',
            'filter.task_created_at' => 'sometimes|array',
            'filter.task_created_at.from' => 'nullable|string',
            'filter.task_created_at.to' => 'nullable|string',
            'filter.client_types' => 'sometimes|array',
            'filter.product_types' => 'sometimes|array',
            'filter.source_types' => 'sometimes|array',
            'filter.source_channels' => 'sometimes|array',
            'filter.budget_company_from' => 'sometimes|numeric',
            'filter.budget_company_to' => 'sometimes|numeric',
            'filter.responsible' => 'sometimes|string',
            'filter.inn' => 'sometimes|string',
            'filter.ogrn' => 'sometimes|string',
            'filter.company_name' => 'sometimes|string',
            'filter.sum_from' => 'sometimes|numeric',
            'filter.sum_to' => 'sometimes|numeric',
            'filter.title' => 'sometimes|string',
            'filter.task_author' => 'sometimes|array',
            'filter.task_responsible' => 'sometimes|array',
            'filter.task_curator' => 'sometimes|array',
            'filter.task_statuses' => 'sometimes|array',
            'filter.is_budget_paid_for' => 'sometimes|boolean',
        ];
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        /** @var User $user */
        $user = $this->user();
        $this->merge([
            'filter' => array_merge($this->filter, [
                'userId' => $user->id,
                'is_budget_paid_for' => ($this->filter['is_budget_paid_for'] ?? null) === 'true'
            ]),
        ]);
    }
}
