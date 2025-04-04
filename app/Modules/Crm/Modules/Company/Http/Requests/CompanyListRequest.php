<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Company\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DealListRequest
 *
 * @property-read int        $page
 * @property-read int        $limit
 * @property-read array|null $filter
 * @property-read array|null $sort
 */
class CompanyListRequest extends FormRequest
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
            'filter.search' => 'nullable|string',
            'filter.onlyMy' => 'sometimes|boolean',
            'filter.name' => 'sometimes|string',
            'filter.inn' => 'sometimes|string',
            'filter.ogrn' => 'sometimes|string',
            'sort' => 'sometimes|array',
            'sort.direction' => 'sometimes|string',
            'sort.column' => 'sometimes|string',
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
                'onlyMy' => $this->filter['onlyMy'] === 'true'
            ])
        ]);
    }
}
