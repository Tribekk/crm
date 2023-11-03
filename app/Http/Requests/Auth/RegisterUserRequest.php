<?php

namespace App\Http\Requests\Auth;

use App\Enums\UserTypeEnum;
use Illuminate\Validation\Rule;
use App\Service\Domain\DomainService;
use Illuminate\Foundation\Http\FormRequest;
use App\Service\Referral\AgentReferralService;

/**
 * @property-read string $type
 */
class RegisterUserRequest extends FormRequest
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

    protected function prepareForValidation()
    {
        $this->merge(['email' => strtolower($this->email)]);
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
            'phone' => ['required', 'string', 'max:20', Rule::unique('users')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')],
            'password' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[a-zA-Z0-9!@#$%^&*()\\[\]{}?=_+-]+$/'],
            'passwordConfirmation' => 'required|string|min:8|max:20|same:password',
            'type' => 'required|string|in:entity,agent,sub_agent',
        ];
    }

}
