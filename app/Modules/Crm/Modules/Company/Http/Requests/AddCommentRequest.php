<?php

namespace App\Modules\Crm\Modules\Company\Http\Requests;

use App\Modules\Crm\Modules\Company\Dto\AddCommentDto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AddCommentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }

    public function toAddCommentDto(): AddCommentDto
    {
        $dto = new AddCommentDto();

        $dto->userId = Auth::user()->id;
        $dto->message = $this->input('message');

        return $dto;
    }
}
