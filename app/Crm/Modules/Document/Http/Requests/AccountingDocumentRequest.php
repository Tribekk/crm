<?php

declare(strict_types=1);

namespace App\Crm\Modules\Document\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 *  Class AccountingDocumentRequest
 *
 * @property-read int        $page
 * @property-read int        $limit
 * @property-read array|null $filter
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class AccountingDocumentRequest extends FormRequest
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
            'filter.search' => 'sometimes|string',
            'filter.createdAt' => 'sometimes|array',
            'filter.createdAt.from' => 'nullable|string',
            'filter.createdAt.to' => 'nullable|string',
            'filter.organization' => 'nullable|string',
        ];
    }
}
