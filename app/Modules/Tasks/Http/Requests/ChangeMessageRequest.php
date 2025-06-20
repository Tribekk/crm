<?php

namespace App\Modules\Tasks\Http\Requests;

use App\Core\Http\Requests\TransformableRequest;
use App\Modules\Tasks\Dto\Request\Patch\ChangeMessage\ChangeMessageDto;
use App\Modules\Tasks\Dto\Request\Patch\ChangeResponsibleUser\ChangeResponsibleDto;
use Illuminate\Support\Facades\Auth;

class ChangeMessageRequest extends TransformableRequest
{
    public function authorize(): bool
    {
        return Auth::user()->can('changeMessage', $this->route('task'));
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string'],
        ];
    }

    public function getTransformerClass(): string
    {
        return ChangeMessageDto::class;
    }

    public function transform(): ChangeMessageDto
    {
        /** @var ChangeMessageDto $dto */
        $dto = parent::transform();
        $dto->userId = Auth::user()->id;
        return $dto;
    }
}
