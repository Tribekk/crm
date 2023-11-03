<?php

declare(strict_types=1);

namespace App\Http\Requests\Auth;

use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class ChangeInfoRequest
 *
 * @property-read string $lastName
 * @property-read string $firstName
 * @property-read string $middleName
 * @property-read string $gender
 * @property-read string $email
 *
 * @package App\Http\Requests\Auth
 *
 */
class ChangeInfoRequest extends FormRequest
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
            'lastName' => ['required', 'string', 'max:30'],
            'firstName' => ['required', 'string', 'max:30'],
            'middleName' => ['required', 'string', 'max:50'],
            'gender' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'timezone' => ['required', 'timezone'],
        ];
    }
}
