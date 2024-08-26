<?php

namespace App\Http\Requests\Tasks;

use App\Http\Dto\Tasks\Request\Comments\AddCommentDto;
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
