<?php

declare(strict_types=1);

namespace App\Http\Requests\User;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateUserRequest
 *
 * @property-read string $lastName
 * @property-read string $firstName
 * @property-read string $middleName
 * @property-read string $email
 * @property-read string $phone
 * @property-read string $password
 * @property-read string $passwordConfirmation
 * @property-read string $sipuniChannels
 * @package App\Http\Requests\User
 */
class UpdateUserRequest extends FormRequest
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
            'lastName' => 'sometimes|string|max:50',
            'firstName' => 'sometimes|string|max:50',
            'middleName' => 'nullable|string|max:50',
            'email' => "sometimes|string|email|unique:users,email,{$this->id},id",
            'phone' => 'nullable|string',
            'timezone' => ['nullable', 'timezone'],
            'password' => ['sometimes', 'nullable', 'string', 'min:6'],
            'passwordConfirmation' => ['required_with:password', 'nullable', 'string', 'min:6', 'same:password'],
            'departmentId' => 'nullable|string',
            'positionId' => 'nullable|string',
            'isSeniority' => 'nullable|boolean',
            'hasSalary' => 'nullable|boolean',
            'dateEmployment' => 'nullable|date',
            'curatorId' => 'nullable|string',
            'sipuniChannels' => 'nullable|array',
            'mailSetting' => 'nullable|array',
            'mailSetting.host' => 'nullable|string',
            'mailSetting.port' => 'nullable|numeric',
            'mailSetting.password' => 'nullable|string',
        ];
    }

    /**
     * Prepare inputs for validation.
     *
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'sipuniChannels' => explode("\n", $this->sipuniChannels),
            'dateEmployment' => $this->dateEmployment ? Carbon::parse($this->dateEmployment)->format('Y-m-d') : null,
        ]);
    }
}
