<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Modules\Tasks\Dto\Request\Comments\AddCommentDto;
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

        $dto->user_id = auth()->user()->id;
        $dto->message = $this->input('message');

        return $dto;
    }
}
