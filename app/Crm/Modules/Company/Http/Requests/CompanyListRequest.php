<?php

declare(strict_types=1);

namespace App\Crm\Modules\Company\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class DealListRequest
 *
 * @property-read int        $page
 * @property-read int        $limit
 * @property-read array|null $filter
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
            'filter.name' => 'sometimes|array',
            'filter.inn' => 'sometimes|array',
            'filter.ogrn' => 'sometimes|string',
        ];
    }
}
