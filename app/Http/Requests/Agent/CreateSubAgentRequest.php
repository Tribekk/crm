<?php

declare(strict_types=1);

namespace App\Http\Requests\Agent;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class CreateSubAgentRequest
 *
 * @property-read string $fio
 * @property-read string $phone
 * @property-read string $email
 * @property-read string $password
 * @property-read string $access
 * @package App\Http\Requests\Agent
 */
class CreateSubAgentRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'fio' => 'required|string|max:255',
            /*'phone' => ['required', new PhoneRule()],*/
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')],
            'password' => 'required|string|min:6',
            'passwordConfirmation' => 'required|string|min:6|same:password',
            'accessType' => ['required', 'numeric', Rule::in([0, 1, 2])],
            'hasSetEmployeeToBid' => 'required|bool',
            'hasCreateBid' => 'required|bool',
            'hasRewardEdit' => 'required|bool',
            'type' => 'required|string|in:employee,sub_agent',
        ];
    }
}
