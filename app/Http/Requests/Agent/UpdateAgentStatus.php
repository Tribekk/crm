<?php

declare(strict_types=1);

namespace App\Http\Requests\Agent;

use App\Enums\AgentStatusEnum;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class UpdateAgentStatus
 *
 * @property-read int $status
 * @package App\Http\Requests\Agent
 */
class UpdateAgentStatus extends FormRequest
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
            'status' => ['required','int',Rule::in(AgentStatusEnum::values())],
        ];
    }
}
