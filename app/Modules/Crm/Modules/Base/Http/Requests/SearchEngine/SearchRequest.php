<?php

declare(strict_types=1);

namespace App\Modules\Crm\Modules\Base\Http\Requests\SearchEngine;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SearchRequest
 *
 * @property-read int    $page
 * @property-read int    $limit
 * @property-read string $search
 */
class SearchRequest extends FormRequest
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
            'search' => 'required|string',
        ];
    }
}
