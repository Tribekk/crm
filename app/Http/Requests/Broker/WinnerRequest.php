<?php

declare(strict_types=1);

namespace App\Http\Requests\Broker;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CompanyRequest
 *
 * @property-read integer|null $per_page
 * @property-read integer|null $page
 * @property-read array|null   $filter
 */
class WinnerRequest extends FormRequest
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
            'filter.name' => 'sometimes|string',
            'filter.statuses' => 'sometimes|array',
            'filter.date_reg_from' => 'sometimes|string',
            'filter.date_reg_to' => 'sometimes|string',
            'filter.is_gos_exclude' => 'sometimes|boolean',
            'filter.is_gos_only' => 'sometimes|boolean',
            'filter.number' => 'sometimes|string',
            'filter.is_smp' => 'sometimes|boolean',
            'filter.guarantee_from' => 'sometimes|numeric',
            'filter.guarantee_to' => 'sometimes|numeric',
            'filter.bidding_law' => 'sometimes|array',
            'filter.contract_count_from' => 'sometimes|numeric',
            'filter.contract_count_to' => 'sometimes|numeric',
            'filter.contract_completed_count_from' => 'sometimes|numeric',
            'filter.contract_completed_count_to' => 'sometimes|numeric',
            'filter.contract_sum_from' => 'sometimes|numeric',
            'filter.contract_sum_to' => 'sometimes|numeric',
            'filter.is_no_experience' => 'sometimes|boolean',
            'filter.protokol_date_from' => 'sometimes|string',
            'filter.protokol_date_to' => 'sometimes|string',
            'filter.revenue_from' => 'sometimes|numeric',
            'filter.revenue_to' => 'sometimes|numeric',
            'filter.profit_from' => 'sometimes|numeric',
            'filter.profit_to' => 'sometimes|numeric',
            'filter.start_price_from' => 'sometimes|numeric',
            'filter.start_price_to' => 'sometimes|numeric',
            'filter.warranty_from' => 'sometimes|numeric',
            'filter.warranty_to' => 'sometimes|numeric',
            'filter.sum_from' => 'sometimes|numeric',
            'filter.sum_to' => 'sometimes|numeric',
            'filter.delivery_date_from' => 'sometimes|string',
            'filter.delivery_date_to' => 'sometimes|string',
            'filter.is_rnp_exclude' => 'sometimes|boolean',
            'sort' => 'sometimes|array',
            'sort.order_by' => 'sometimes|string',
            'sort.direction' => 'sometimes|string',
        ];
    }
}
