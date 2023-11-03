<?php

declare(strict_types=1);

namespace App\Http\Requests\Agent;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateSubAgentRequest
 *
 * @property-read array $rates
 *
 * @package App\Http\Requests\Agent
 */
class CreateAgentRateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'rates' => 'array',
            'rates.*.*.bankSlug' => ['required', 'string'],
            'rates.*.*.typeProduct' => 'required|integer',
            'rates.*.*.excess' => 'required|numeric',
            'rates.*.*.startRate' => 'required|numeric',
            'rates.*.*.integratorFactor' => 'required|numeric',
        ];
    }
}
