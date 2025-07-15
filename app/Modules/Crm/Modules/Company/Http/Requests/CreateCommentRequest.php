<?php

namespace App\Modules\Crm\Modules\Company\Http\Requests;

use App\Http\Requests\AuthFormRequest;

/**
 * Class CreateCommentRequest
 *
 * @property-read string $message
 *
 * @package App\Modules\Crm\Modules\Company\Http\Requests
 *
 * @author  leliaoff <leliaoff@ya.ru>
 */
class CreateCommentRequest extends AuthFormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }
}
