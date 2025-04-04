<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Boards\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DealListRequest
 *
 * @property-read array|null $filter
 * @property-read string|null $state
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
            'filter' => 'sometimes|array',
            'filter.search' => 'nullable|string',
            'filter.createdAt' => 'sometimes|array',
            'filter.createdAt.from' => 'nullable|string',
            'filter.createdAt.to' => 'nullable|string',
            'filter.is_budget_paid_for' => 'sometimes|boolean',
            'state' => 'nullable|string',
            'cursor' => 'nullable|string',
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
            'state' => $this->get('state')
        ]);
    }
}
