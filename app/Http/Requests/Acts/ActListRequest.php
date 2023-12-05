<?php

namespace App\Http\Requests\Acts;

use Illuminate\Foundation\Http\FormRequest;

class ActListRequest extends FormRequest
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
            'page' => 'nullable|integer',
            'items_per_page' => 'nullable|integer',
            'filter.agent_name' => 'nullable|string',
            'filter.agent_id' => 'nullable|integer',
            'filter.year' => 'nullable|integer',
            'filter.month' => 'nullable|integer',
        ];
    }
}
