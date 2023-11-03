<?php

declare(strict_types=1);

namespace App\Http\Requests\Agent;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class CreateSubAgentRequest
 *
 * @property-read string $bankSlug
 *
 * @package App\Http\Requests\Agent
 */
class DeleteAgentRateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'bankSlug' => ['required', 'string', Rule::notIn(['DEFAULT'])],
        ];
    }
}
