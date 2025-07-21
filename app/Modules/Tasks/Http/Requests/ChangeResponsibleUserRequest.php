<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Http\Requests\AuthFormRequest;
use Illuminate\Support\Facades\Auth;


/**
 * @property-read string $responsibleUserId
 */
class ChangeResponsibleUserRequest extends AuthFormRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeResponsible', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'responsibleUserId' => ['required', 'string', 'exists:users,id'],
        ];
    }
}
