<?php

namespace App\Http\Requests\Role;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class RoleRequest
 *
 * @property-read int|null $page
 * @property-read int|null $limit
 * @property-read array    $filter
 *
 * @package App\Http\Requests\Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'page' => 'nullable|integer',
            'limit' => 'nullable|integer',
            'filter' => 'nullable|array',
            'filter.search' => 'nullable|string',
        ];
    }

}
