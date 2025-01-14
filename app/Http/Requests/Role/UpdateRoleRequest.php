<?php

namespace App\Http\Requests\Role;

use App\Http\Dto\Role\UpdateRoleDto;
use ClassTransformer\Hydrator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateRoleRequest
 *
 * @property-read string $name
 * @property-read array  $permissions
 *
 * @package App\Http\Requests\Role
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class UpdateRoleRequest extends FormRequest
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
            'name' => 'required|string',
            'permissions' => 'sometimes|array',
        ];
    }

    public function toDto(): UpdateRoleDto
    {
        return (new Hydrator())->create(UpdateRoleDto::class, $this->all());
    }
}
