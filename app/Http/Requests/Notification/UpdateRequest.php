<?php

declare(strict_types=1);

namespace App\Http\Requests\Notification;

use App\Http\Rules\BoolOrArrayRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Class UpdateRequest
 * @property-read string $field
 * @property-read bool $value
 *
 * @package App\Http\Requests\Device
 */
class UpdateRequest extends FormRequest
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
            'field' => ['required', 'string', 'max:255', Rule::in(['receive_email','receive_email_sub','new_message','statuses','yocoins','agent_changed_data', 'push_notifications'])],
            'value' => ['required', new BoolOrArrayRule()],
        ];
    }
}
