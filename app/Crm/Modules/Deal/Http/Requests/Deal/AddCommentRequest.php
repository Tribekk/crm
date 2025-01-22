<?php

namespace App\Crm\Modules\Deal\Http\Requests\Deal;

use App\Crm\Modules\Deal\Dto\AddCommentDto;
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
