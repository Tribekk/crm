<?php

declare(strict_types=1);

namespace App\Crm\Modules\Boards\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DealListRequest
 *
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
            'filter' => 'sometimes|array',
            'filter.createdAt' => 'sometimes|array',
            'filter.createdAt.from' => 'sometimes|string',
            'filter.createdAt.to' => 'sometimes|string',
        ];
    }
}
