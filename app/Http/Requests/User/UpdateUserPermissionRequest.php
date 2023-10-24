<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateUserPermissionRequest
 *
 * @property-read array $permissions
 * @property-read array $roles
 *
 * @package App\Http\Requests\Access
 */
class UpdateUserPermissionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'permissions' => 'sometimes|array',
            'roles' => 'sometimes|array',
        ];
    }

}
