<?php

declare(strict_types=1);

namespace App\Http\Requests\Broker;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CompanyRequest
 *
 * @property-read integer|null $per_page
 * @property-read string|null  $cursor
 * @property-read array|null   $filter
 */
class CompanyRequest extends FormRequest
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
            'per_page' => 'sometimes|int',
            'cursor' => 'nullable|string',
            'filter' => 'sometimes|array',
            'filter.inn' => 'sometimes|string',
            'filter.is_gos_exclude' => 'sometimes|boolean',
            'filter.is_gos_only' => 'sometimes|boolean',
            'filter.date_reg_from' => 'sometimes|string',
            'filter.date_reg_to' => 'sometimes|string',
            'filter.revenue_from' => 'sometimes|numeric',
            'filter.revenue_to' => 'sometimes|numeric',
            'filter.profit_from' => 'sometimes|numeric',
            'filter.profit_to' => 'sometimes|numeric',
            'filter.contract_count_from' => 'sometimes|int',
            'filter.contract_count_to' => 'sometimes|int',
            'filter.contract_completed_count_from' => 'sometimes|int',
            'filter.contract_completed_count_to' => 'sometimes|int',
            'filter.contract_sum_from' => 'sometimes|numeric',
            'filter.contract_sum_to' => 'sometimes|numeric',
            'filter.statuses' => 'sometimes|array',
            'filter.name' => 'sometimes|string',
        ];
    }
}
