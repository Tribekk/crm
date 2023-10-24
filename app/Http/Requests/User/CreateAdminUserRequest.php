<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateSubAgentRequest
 *
 * @property-read string $fio
 * @property-read string $email
 * @property-read string $phone
 * @property-read string $password
 * @property-read string $passwordConfirmation
 * @package App\Http\Requests\User
 */
class CreateAdminUserRequest extends FormRequest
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
            'fio' => 'required|string|max:255',
            'email' => "required|string|email|unique:users,email",
            'phone' => 'sometimes|nullable|string',
            'password' => 'required|string|min:6',
            'passwordConfirmation' => 'required|string|min:6|same:password',
            'roles' => 'sometimes|array',
        ];
    }
}
