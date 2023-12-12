<?php

namespace App\Http\Requests\Bid\Note;

use App\Models\ModelNote;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class GetByBidsRequest extends FormRequest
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
            'subjectType' => ['required', Rule::in(array_keys(ModelNote::NOTE_TYPES))],
            'subjectIds' => ['required', 'array'],
            'subjectIds.*' => ['required', 'uuid'],
        ];
    }
}
