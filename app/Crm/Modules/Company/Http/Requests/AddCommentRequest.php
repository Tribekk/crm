<?php

namespace App\Crm\Modules\Company\Http\Requests;

use App\Crm\Modules\Company\Dto\AddCommentDto;
use App\Helpers\Yo;
use Illuminate\Foundation\Http\FormRequest;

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

        $dto->user_id = Yo::user()->id;
        $dto->message = $this->input('message');

        return $dto;
    }
}
